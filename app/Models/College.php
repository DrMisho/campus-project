<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class College extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'external_aicte_id',
        'slug',
        'name',
        'university_affiliation',
        'institution_type',
        'state',
        'district',
        'city',
        'address',
        'pincode',
        'latitude',
        'longitude',
        'website_url',
        'established_year',
        'annual_tuition_min_inr',
        'annual_tuition_max_inr',
        'hostel_fee_annual_inr',
        'avg_placement_lpa',
        'placement_rate_percent',
        'streams',
        'description',
        'facilities_summary',
        'is_verified',
        'verification_status',
        'last_audited_at',
        'is_active',
        'data_source',
        'external_synced_at',
        'raw_external_payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'established_year' => 'integer',
            'annual_tuition_min_inr' => 'integer',
            'annual_tuition_max_inr' => 'integer',
            'hostel_fee_annual_inr' => 'integer',
            'avg_placement_lpa' => 'decimal:2',
            'placement_rate_percent' => 'decimal:2',
            'streams' => 'array',
            'facilities_summary' => 'array',
            'is_verified' => 'boolean',
            'last_audited_at' => 'datetime',
            'is_active' => 'boolean',
            'external_synced_at' => 'datetime',
            'raw_external_payload' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (College $college): void {
            if (blank($college->slug)) {
                $college->slug = static::generateUniqueSlug($college->name, $college->district ?? $college->city);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?string $location = null, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($name . ($location ? ' ' . $location : '')));
        if ($base === '') {
            $base = 'college-' . Str::lower(Str::random(6));
        }

        $slug = $base;
        $counter = 2;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->registerMediaConversions(function (?Media $media = null): void {
                $this->addMediaConversion('thumb')
                    ->fit(Fit::Crop, 200, 200)
                    ->nonQueued();
            });

        $this->addMediaCollection('campus_gallery')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->registerMediaConversions(function (?Media $media = null): void {
                $this->addMediaConversion('card')
                    ->fit(Fit::Crop, 800, 500)
                    ->nonQueued();

                $this->addMediaConversion('thumb')
                    ->fit(Fit::Crop, 300, 200)
                    ->nonQueued();
            });

        // Reserved for Phase 3 Field Auditors
        $this->addMediaCollection('audit_photos')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(CollegeProgram::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(AssessmentRecommendation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    public function scopeGeoTagged(Builder $query): Builder
    {
        return $query->whereNotNull('latitude')->whereNotNull('longitude');
    }

    public function scopeInState(Builder $query, string $state): Builder
    {
        return $query->where('state', $state);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $like = '%' . trim($term) . '%';

        return $query->where(function (Builder $sub) use ($like): void {
            $sub->where('name', 'like', $like)
                ->orWhere('university_affiliation', 'like', $like)
                ->orWhere('city', 'like', $like)
                ->orWhere('district', 'like', $like)
                ->orWhere('state', 'like', $like);
        });
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function initials(): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\s]+/', ' ', $this->name) ?? $this->name;
        $parts = array_values(array_filter(preg_split('/\s+/', trim($clean)) ?: []));

        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }

        return strtoupper(substr($parts[0] ?? 'EV', 0, 2));
    }

    public function logoUrl(): ?string
    {
        $url = $this->getFirstMediaUrl('logo', 'thumb');

        return $url !== '' ? $url : ($this->getFirstMediaUrl('logo') ?: null);
    }

    public function formattedTuitionRange(): string
    {
        $min = $this->annual_tuition_min_inr;
        $max = $this->annual_tuition_max_inr;

        if ($min === null && $max === null) {
            return 'Fee data pending';
        }

        $formatInr = static function (int $amount): string {
            if ($amount >= 100000) {
                $lakhs = $amount / 100000;

                return '₹' . rtrim(rtrim(number_format($lakhs, 2), '0'), '.') . 'L';
            }

            return '₹' . number_format($amount);
        };

        if ($min !== null && $max !== null && $min !== $max) {
            return "{$formatInr($min)} – {$formatInr($max)} / yr";
        }

        return $formatInr($min ?? $max) . ' / yr';
    }
}
