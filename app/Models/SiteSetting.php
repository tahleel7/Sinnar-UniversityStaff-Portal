<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    public const HERO_CIRCULAR_IMAGE_KEY = 'hero_circular_image';
    public const HERO_CIRCULAR_SLIDES_KEY = 'hero_circular_slides';
    public const DEFAULT_HERO_CIRCULAR_IMAGE = 'images/faculty-members-hero.jpg';

    protected $fillable = ['key', 'value'];

    /**
     * Retrieve a setting value with caching.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("site_setting.{$key}", function () use ($key, $default) {
            $record = static::where('key', $key)->first();

            return $record !== null ? $record->value : $default;
        });
    }

    /**
     * Store or update a setting value and clear its cache.
     */
    public static function setValue(string $key, mixed $value): void
    {
        if (is_array($value)) {
            $storedValue = static::encodeHeroSlides($value);
        } elseif ($value === null) {
            $storedValue = null;
        } else {
            $storedValue = (string) $value;
        }

        static::updateOrCreate(['key' => $key], ['value' => $storedValue]);
        Cache::forget("site_setting.{$key}");
    }

    /**
     * Delete a setting record so it reverts to default.
     */
    public static function forgetValue(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget("site_setting.{$key}");
    }

    /**
     * Normalize a stored slide path for consistent DB storage and public/storage resolution.
     */
    public static function normalizeSlidePath(mixed $path): ?string
    {
        if (!is_string($path)) {
            return null;
        }

        $normalized = str_replace('\\', '/', trim($path));
        $normalized = ltrim($normalized, '/');

        if ($normalized === '' || $normalized === 'none' || $normalized === 'null') {
            return null;
        }

        if (str_starts_with($normalized, 'public/storage/')) {
            $normalized = substr($normalized, strlen('public/storage/'));
        } elseif (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        return $normalized !== '' ? $normalized : null;
    }

    /**
     * Encode slide paths as clean JSON without escaped slashes.
     *
     * @param  array<int, mixed>  $slides
     */
    public static function encodeHeroSlides(array $slides): string
    {
        $clean = [];
        foreach ($slides as $slide) {
            $normalized = static::normalizeSlidePath($slide);
            if ($normalized !== null) {
                $clean[] = $normalized;
            }
        }

        $encoded = json_encode(array_values($clean), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $encoded !== false ? $encoded : '[]';
    }

    /**
     * Return raw stored slide paths (supports legacy single-image, plain string, array, or malformed JSON safely).
     *
     * @return array<int, string>
     */
    public static function getRawHeroSlides(): array
    {
        $rawSlides = static::getValue(self::HERO_CIRCULAR_SLIDES_KEY);

        if (is_array($rawSlides)) {
            return static::filterSlidePaths($rawSlides);
        }

        if (is_string($rawSlides)) {
            $trimmed = trim($rawSlides);

            if ($trimmed === 'none') {
                return [];
            }

            if ($trimmed !== '' && $trimmed !== 'null') {
                $decoded = json_decode($trimmed, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    if (is_array($decoded)) {
                        return static::filterSlidePaths($decoded);
                    }
                    if (is_string($decoded)) {
                        $normalized = static::normalizeSlidePath($decoded);

                        return $normalized !== null ? [$normalized] : [];
                    }

                    return [];
                }

                // Plain path string (not malformed JSON array/object)
                if (!str_starts_with($trimmed, '[') && !str_starts_with($trimmed, '{')) {
                    $normalized = static::normalizeSlidePath($trimmed);

                    return $normalized !== null ? [$normalized] : [];
                }

                // Incomplete/corrupted JSON: fail safely instead of throwing
                return [];
            }
        }

        $single = static::getValue(self::HERO_CIRCULAR_IMAGE_KEY, self::DEFAULT_HERO_CIRCULAR_IMAGE);
        if (!is_string($single)) {
            return [];
        }

        $normalized = static::normalizeSlidePath($single);

        return $normalized !== null ? [$normalized] : [];
    }

    /**
     * Resolve a single slide path to a verified public URL, or null if missing.
     */
    public static function resolveSlideUrl(string $path): ?string
    {
        $normalized = static::normalizeSlidePath($path);
        if ($normalized === null) {
            return null;
        }

        if ($normalized === self::DEFAULT_HERO_CIRCULAR_IMAGE) {
            return asset(self::DEFAULT_HERO_CIRCULAR_IMAGE);
        }

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return $normalized;
        }

        if (Storage::disk('public')->exists($normalized)) {
            return asset('storage/' . $normalized);
        }

        if (is_file(public_path($normalized))) {
            return asset($normalized);
        }

        return null;
    }

    /**
     * Resolve all active slide URLs for the homepage circular hero slider.
     *
     * @return array<int, string>
     */
    public static function resolveHeroCircularSlides(): array
    {
        $urls = [];

        foreach (static::getRawHeroSlides() as $path) {
            $url = static::resolveSlideUrl($path);
            if ($url !== null) {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    /**
     * @param  array<int|string, mixed>  $items
     * @return array<int, string>
     */
    private static function filterSlidePaths(array $items): array
    {
        $clean = [];
        foreach ($items as $item) {
            $normalized = static::normalizeSlidePath($item);
            if ($normalized !== null) {
                $clean[] = $normalized;
            }
        }

        return $clean;
    }

    /**
     * Resolve the primary hero circular image URL (backward compatible).
     */
    public static function resolveHeroCircularImageUrl(): ?string
    {
        $slides = static::resolveHeroCircularSlides();
        return $slides[0] ?? null;
    }
}
