<?php

namespace App\Services\Colleges;

use App\Exceptions\ExternalApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class IndianCollegesApiService
{
    private const STATES_CACHE_KEY = 'indian_colleges_states';

    private const STATES_CACHE_TTL_SECONDS = 86400;

    private function client(): PendingRequest
    {
        $baseUrl = rtrim((string) config('services.indian_colleges.base_url', 'https://indian-colleges-list.vercel.app/api'), '/');
        $timeout = (int) config('services.indian_colleges.timeout', 45);

        return Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout($timeout)
            ->retry(2, 500, throw: false);
    }

    /**
     * Fetch the list of available Indian states & UTs (cached for 24 hours).
     *
     * @return list<array{name: string, slug: string}>
     */
    public function getStates(bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(self::STATES_CACHE_KEY);
        }

        return Cache::remember(self::STATES_CACHE_KEY, self::STATES_CACHE_TTL_SECONDS, function (): array {
            try {
                $response = $this->client()->get('/institutions/states');

                if (! $response->successful()) {
                    throw new ExternalApiException(
                        'Failed to fetch Indian states from the AICTE Colleges API.',
                        $response->status(),
                    );
                }

                $payload = $response->json();
                $rawStates = is_array($payload) && isset($payload['states']) && is_array($payload['states'])
                    ? $payload['states']
                    : (is_array($payload) ? $payload : []);

                $normalized = [];
                foreach ($rawStates as $item) {
                    if (is_string($item)) {
                        $normalized[] = [
                            'name' => $item,
                            'slug' => str($item)->slug()->toString(),
                        ];
                    } elseif (is_array($item) && filled($item['name'] ?? null)) {
                        $name = (string) $item['name'];
                        $normalized[] = [
                            'name' => $name,
                            'slug' => (string) ($item['slug'] ?? str($name)->slug()->toString()),
                        ];
                    }
                }

                return $normalized;
            } catch (ExternalApiException $e) {
                throw $e;
            } catch (Throwable $e) {
                throw new ExternalApiException(
                    'External Indian Colleges API timed out or could not be reached while loading states.',
                    null,
                    $e,
                );
            }
        });
    }

    /**
     * Search institutions in a state. Upstream requires both state and q (>= 3 chars).
     *
     * @return array{total: int, page: int, limit: int, results: list<array<string, mixed>>}
     */
    public function search(string $state, string $query, int $page = 1, int $limit = 20): array
    {
        $state = trim($state);
        $query = trim($query);

        if ($state === '') {
            throw new ExternalApiException('Please select an Indian state before searching.');
        }

        if (mb_strlen($query) < 3) {
            throw new ExternalApiException('Search query must be at least 3 characters.');
        }

        $page = max(1, $page);
        $limit = max(1, min(100, $limit));

        try {
            $response = $this->client()->get('/institutions/search', [
                'state' => $state,
                'q' => $query,
                'page' => $page,
                'limit' => $limit,
            ]);

            if (! $response->successful()) {
                throw new ExternalApiException(
                    'External AICTE search request failed (HTTP ' . $response->status() . ').',
                    $response->status(),
                );
            }

            $payload = $response->json();
            if (! is_array($payload)) {
                throw new ExternalApiException('Unexpected response format from the AICTE Colleges API.');
            }

            $results = isset($payload['results']) && is_array($payload['results'])
                ? array_values($payload['results'])
                : [];

            return [
                'total' => (int) ($payload['total'] ?? count($results)),
                'page' => (int) ($payload['page'] ?? $page),
                'limit' => (int) ($payload['limit'] ?? $limit),
                'results' => $results,
            ];
        } catch (ExternalApiException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new ExternalApiException(
                'Unable to complete search against the external AICTE Colleges API.',
                null,
                $e,
            );
        }
    }

    /**
     * Fetch all institutions for a single Indian state (cached briefly to support chunked imports).
     *
     * @return list<array<string, mixed>>
     */
    public function getByState(string $state, bool $useCache = true): array
    {
        $state = trim($state);
        if ($state === '') {
            throw new ExternalApiException('A valid state name is required.');
        }

        $cacheKey = 'indian_colleges_state_' . md5(mb_strtolower($state));

        $fetcher = function () use ($state): array {
            try {
                $encodedState = rawurlencode($state);
                $response = $this->client()->get("/institutions/states/{$encodedState}");

                if (! $response->successful()) {
                    throw new ExternalApiException(
                        "Failed to fetch colleges for state '{$state}' (HTTP {$response->status()}).",
                        $response->status(),
                    );
                }

                $payload = $response->json();

                if (is_array($payload) && isset($payload['institutions']) && is_array($payload['institutions'])) {
                    return array_values($payload['institutions']);
                }

                if (is_array($payload) && isset($payload['results']) && is_array($payload['results'])) {
                    return array_values($payload['results']);
                }

                if (is_array($payload) && array_is_list($payload)) {
                    return $payload;
                }

                return [];
            } catch (ExternalApiException $e) {
                throw $e;
            } catch (Throwable $e) {
                throw new ExternalApiException(
                    "External API timed out while fetching institutions for '{$state}'.",
                    null,
                    $e,
                );
            }
        };

        if (! $useCache) {
            Cache::forget($cacheKey);

            return $fetcher();
        }

        return Cache::remember($cacheKey, 1800, $fetcher);
    }

    /**
     * Fetch full institution details including offered programmes/courses.
     *
     * @return array<string, mixed>|null
     */
    public function getInstitutionDetails(string $state, string $aicteId): ?array
    {
        $state = trim($state);
        $aicteId = trim($aicteId);

        if ($state === '' || $aicteId === '') {
            return null;
        }

        try {
            $encodedState = rawurlencode($state);
            $encodedId = rawurlencode($aicteId);
            $response = $this->client()->get("/institutions/states/{$encodedState}/{$encodedId}");

            if ($response->status() === 404) {
                return null;
            }

            if (! $response->successful()) {
                throw new ExternalApiException(
                    "Failed to fetch institution details for AICTE ID {$aicteId} (HTTP {$response->status()}).",
                    $response->status(),
                );
            }

            $payload = $response->json();

            if (! is_array($payload)) {
                return null;
            }

            return isset($payload['institution']) && is_array($payload['institution'])
                ? $payload['institution']
                : $payload;
        } catch (ExternalApiException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new ExternalApiException(
                "Unable to fetch institution details for AICTE ID {$aicteId}.",
                null,
                $e,
            );
        }
    }
}
