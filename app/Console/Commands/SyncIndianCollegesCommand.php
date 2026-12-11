<?php

namespace App\Console\Commands;

use App\Exceptions\ExternalApiException;
use App\Services\Colleges\CollegeImportService;
use App\Services\Colleges\IndianCollegesApiService;
use Illuminate\Console\Command;

class SyncIndianCollegesCommand extends Command
{
    protected $signature = 'colleges:sync-state
                            {state : Indian state or UT name (e.g. "Karnataka")}
                            {--limit=0 : Maximum number of records to import (0 = all)}
                            {--skip-existing : Skip colleges already imported by AICTE ID}';

    protected $description = 'Sync Indian colleges for a specific state from the anburocky3/indian-colleges-data AICTE API';

    public function handle(
        IndianCollegesApiService $apiService,
        CollegeImportService $importService,
    ): int {
        $state = trim((string) $this->argument('state'));
        $limit = max(0, (int) $this->option('limit'));
        $skipExisting = (bool) $this->option('skip-existing');

        $this->info("Fetching AICTE colleges for state: {$state}...");

        try {
            $records = $apiService->getByState($state, useCache: false);
        } catch (ExternalApiException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if ($limit > 0) {
            $records = array_slice($records, 0, $limit);
        }

        $total = count($records);
        if ($total === 0) {
            $this->warn("No institutions returned for '{$state}'.");

            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $counts = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0];

        foreach ($records as $record) {
            if (! is_array($record)) {
                $counts['failed']++;
                $bar->advance();

                continue;
            }

            $record['state'] = $record['state'] ?? $state;

            try {
                $result = $importService->upsertExternalRecord($record, $skipExisting);
                $counts[$result['status']]++;
            } catch (\Throwable) {
                $counts['failed']++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['State', 'Total Processed', 'Created', 'Updated', 'Skipped', 'Failed'],
            [[$state, $total, $counts['created'], $counts['updated'], $counts['skipped'], $counts['failed']]],
        );

        return self::SUCCESS;
    }
}
