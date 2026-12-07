<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\Setting\SettingRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use JsonException;
use Throwable;

class SettingService
{
    private const CACHE_KEY = 'application_settings:v1';

    private const FILE_DISK = 'public';

    public function __construct(private readonly SettingRepositoryInterface $repository)
    {
        //
    }

    /**
     * Return all settings indexed by setting key.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => $this->buildCache()
        );
    }

    /**
     * Return settings grouped for the admin interface.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function grouped(): array
    {
        return collect($this->all())
            ->values()
            ->groupBy('group')
            ->map(fn ($settings) => $settings->values()->all())
            ->all();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), "{$key}.value", $default);
    }

    public function raw(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), "{$key}.raw_value", $default);
    }

    /**
     * Return only settings that may be exposed publicly.
     *
     * @return array<string, mixed>
     */
    public function publicSettings(): array
    {
        return collect($this->all())
            ->filter(fn (array $setting): bool => $setting['is_public'])
            ->mapWithKeys(fn (array $setting): array => [
                $setting['key'] => $setting['value'],
            ])
            ->all();
    }

    /**
     * Update normal values and uploaded files.
     *
     * @param  array<string, mixed>  $values
     * @param  array<string, UploadedFile|null>  $files
     */
    public function updateMany(array $values, array $files = []): void
    {
        $files = array_filter(
            $files,
            fn (mixed $file): bool => $file instanceof UploadedFile
        );

        $keys = array_values(array_unique([
            ...array_keys($values),
            ...array_keys($files),
        ]));

        if ($keys === []) {
            return;
        }

        $settings = $this->repository->findByKeys($keys);

        $missingKeys = array_values(array_diff(
            $keys,
            $settings->keys()->all()
        ));

        if ($missingKeys !== []) {
            throw ValidationException::withMessages([
                'settings' => [
                    'Unknown setting keys: '.implode(', ', $missingKeys),
                ],
            ]);
        }

        /** @var array<string, string|null> $updates */
        $updates = [];

        /** @var array<int, string> $newFilePaths */
        $newFilePaths = [];

        /** @var array<int, string> $oldFilePaths */
        $oldFilePaths = [];

        try {
            foreach ($values as $key => $value) {
                /** @var Setting $setting */
                $setting = $settings->get($key);

                // If it is a file setting and a file upload exists, the file loop below handles it.
                // If a string path is provided (e.g. from Media Library selection), save the path.
                if ($this->isFileSetting($setting)) {
                    if (isset($files[$key]) && $files[$key] instanceof UploadedFile) {
                        continue;
                    }
                    if (filled($value)) {
                        $updates[$key] = (string) $value;
                    }
                    continue;
                }

                $updates[$key] = $this->normalizeValue(
                    $value,
                    $setting->type
                );
            }

            foreach ($files as $key => $file) {
                /** @var Setting $setting */
                $setting = $settings->get($key);

                if (! $this->isFileSetting($setting)) {
                    throw ValidationException::withMessages([
                        "files.{$key}" => [
                            "{$key} is not configured as a file setting.",
                        ],
                    ]);
                }

                $newPath = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $file,
                    "settings/{$setting->group}",
                    self::FILE_DISK,
                    1600,
                    1600,
                    85,
                    'webp'
                );

                $updates[$key] = $newPath;
                $newFilePaths[] = $newPath;

                if (
                    filled($setting->value) &&
                    Storage::disk(self::FILE_DISK)->exists($setting->value)
                ) {
                    $oldFilePaths[] = $setting->value;
                }
            }

            DB::transaction(function () use ($updates, $settings): void {
                foreach ($updates as $key => $value) {
                    /** @var Setting $setting */
                    $setting = $settings->get($key);

                    $this->repository->updateValue($setting, $value);
                }
            });
        } catch (Throwable $exception) {
            // Database update failed, so remove newly uploaded files.
            if ($newFilePaths !== []) {
                Storage::disk(self::FILE_DISK)->delete($newFilePaths);
            }

            throw $exception;
        }

        // Clear only after the database transaction succeeds.
        $this->clearCache();

        // New values are committed, so old files are no longer needed.
        if ($oldFilePaths !== []) {
            Storage::disk(self::FILE_DISK)->delete(
                array_unique($oldFilePaths)
            );
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Build a serializable cache payload instead of caching Eloquent models.
     *
     * @return array<string, array<string, mixed>>
     */
    private function buildCache(): array
    {
        return $this->repository
            ->all()
            ->mapWithKeys(function (Setting $setting): array {
                return [
                    $setting->key => [
                        'id' => $setting->id,
                        'key' => $setting->key,
                        'group' => $setting->group,
                        'type' => $setting->type,
                        'value' => $this->castValue(
                            $setting->value,
                            $setting->type
                        ),
                        'raw_value' => $setting->value,
                        'properties' => $setting->properties ?? [],
                        'is_public' => $setting->is_public,
                    ],
                ];
            })
            ->all();
    }

    private function normalizeValue(mixed $value, string $type): ?string
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean' => filter_var(
                $value,
                FILTER_VALIDATE_BOOLEAN
            ) ? '1' : '0',

            'integer' => (string) (int) $value,

            'float', 'decimal' => $this->normalizeDecimal($value),

            'json' => $this->encodeJson($value),

            default => is_string($value)
                ? trim($value)
                : (string) $value,
        };
    }

    private function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean' => filter_var(
                $value,
                FILTER_VALIDATE_BOOLEAN
            ),

            'integer' => (int) $value,

            'float', 'decimal' => (float) $value,

            'json' => $this->decodeJson($value),

            default => $value,
        };
    }

    private function normalizeDecimal(mixed $value): string
    {
        $formatted = number_format(
            (float) $value,
            8,
            '.',
            ''
        );

        $formatted = rtrim(rtrim($formatted, '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }

    /**
     * @throws JsonException
     */
    private function encodeJson(mixed $value): string
    {
        if (is_string($value)) {
            // Validate an already encoded JSON value.
            json_decode($value, true, 512, JSON_THROW_ON_ERROR);

            return $value;
        }

        return json_encode(
            $value,
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
        );
    }

    private function decodeJson(string $value): mixed
    {
        try {
            return json_decode(
                $value,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return null;
        }
    }

    private function isFileSetting(Setting $setting): bool
    {
        return in_array(
            $setting->type,
            ['file', 'image'],
            true
        );
    }
}
