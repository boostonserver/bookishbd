<?php

namespace App\Services;

use App\Models\Slider;
use App\Repositories\Slider\SliderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class SliderService
{
    private const CACHE_KEY = 'storefront:hero-sliders:v1';

    private const IMAGE_DISK = 'public';

    public function __construct(
        private readonly SliderRepositoryInterface $repository
    ) {}

    public function paginate(
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->repository->paginate($perPage);
    }

    /**
     * Return currently visible sliders for the storefront.
     *
     * @return array<int, array<string, mixed>>
     */
    public function active(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            now()->addMinutes(5),
            function (): array {
                return $this->repository
                    ->active()
                    ->map(static fn (Slider $slider): array => [
                        'id' => (int) $slider->id,
                        'badge' => (string) $slider->badge,
                        'title' => (string) $slider->title,
                        'subtitle' => (string) $slider->subtitle,
                        'button_text' => (string) $slider->button_text,
                        'button_url' => (string) $slider->button_url,
                        'open_in_new_tab' => (bool) $slider->open_in_new_tab,
                        'image_url' => image_thumb($slider->image ?: $slider->image_url, 1250, 460, 78, 'webp'),
                        'image_mobile_url' => image_thumb($slider->image ?: $slider->image_url, 600, 221, 78, 'webp'),
                        'image_alt' => (string) (
                            $slider->image_alt ?: $slider->title
                        ),
                        'sort_order' => (int) $slider->sort_order,
                    ])
                    ->values()
                    ->all();
            }
        );
    }

    public function create(
        array $data,
        ?UploadedFile $image = null
    ): Slider {
        $path = $data['image_path'] ?? '';
        if ($image instanceof UploadedFile) {
            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $image,
                'hero-sliders',
                self::IMAGE_DISK,
                1920,
                800,
                85,
                'webp'
            );
        }
        unset($data['image_path']);

        try {
            $slider = DB::transaction(
                fn (): Slider => $this->repository->create([
                    ...$data,
                    'image' => $path,
                ])
            );
        } catch (Throwable $exception) {
            if ($image instanceof UploadedFile) {
                Storage::disk(self::IMAGE_DISK)->delete($path);
            }

            throw $exception;
        }

        $this->clearCache();

        return $slider;
    }

    public function update(
        Slider $slider,
        array $data,
        ?UploadedFile $image = null
    ): Slider {
        $oldImage = $slider->image;
        $newImage = null;

        if ($image instanceof UploadedFile) {
            $newImage = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $image,
                'hero-sliders',
                self::IMAGE_DISK,
                1920,
                800,
                85,
                'webp'
            );

            $data['image'] = $newImage;
        } elseif (!empty($data['image_path'])) {
            $data['image'] = $data['image_path'];
        }
        unset($data['image_path']);

        try {
            $slider = DB::transaction(
                fn (): Slider => $this->repository->update(
                    $slider,
                    $data
                )
            );
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk(self::IMAGE_DISK)->delete(
                    $newImage
                );
            }

            throw $exception;
        }

        if ($newImage) {
            $this->deleteLocalImage($oldImage);
        }

        $this->clearCache();

        return $slider;
    }

    public function delete(Slider $slider): void
    {
        $image = $slider->image;

        DB::transaction(
            fn (): mixed => $this->repository->delete($slider)
        );

        $this->deleteLocalImage($image);
        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('storefront:homepage:catalog:v4');
        Cache::forget('storefront:homepage:catalog:v5');
        Cache::increment('catalog:version');
    }

    private function deleteLocalImage(?string $path): void
    {
        if (
            blank($path) ||
            Str::startsWith($path, ['http://', 'https://'])
        ) {
            return;
        }

        $disk = Storage::disk(self::IMAGE_DISK);

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
