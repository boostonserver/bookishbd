<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Models\Media;
use App\Repositories\Media\MediaRepositoryInterface;
use App\Services\Image\ImageOptimizationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaService
{
    private const MEDIA_DISK = 'public';

    public function __construct(
        private readonly MediaRepositoryInterface $repository,
        private readonly ImageOptimizationService $imageOptimizer
    ) {}

    /**
     * @param array{search?: ?string, date?: ?string, mime_type?: ?string} $filters
     */
    public function paginate(array $filters, int $perPage = 40): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function find(int $id): ?Media
    {
        return $this->repository->findById($id);
    }

    public function storeUploadedFile(
        UploadedFile $file,
        ?string $title = null,
        ?string $altText = null
    ): Media {
        $folder = 'media/' . now()->format('Y/m');
        $stored = $this->imageOptimizer->optimizeAndStore(
            $file,
            $folder,
            self::MEDIA_DISK,
            1920,
            1920,
            85,
            'webp'
        );

        $baseName = pathinfo($stored['original_name'], PATHINFO_FILENAME);
        $displayTitle = filled($title)
            ? (string) $title
            : ucwords(str_replace(['-', '_'], ' ', $baseName));

        return $this->repository->create([
            'disk' => self::MEDIA_DISK,
            'path' => $stored['path'],
            'file_name' => $stored['file_name'],
            'original_name' => $stored['original_name'],
            'mime_type' => $stored['mime_type'],
            'size_bytes' => $stored['size_bytes'],
            'width' => $stored['width'],
            'height' => $stored['height'],
            'title' => $displayTitle,
            'alt_text' => $altText ?? $displayTitle,
        ]);
    }

    public function update(Media $media, array $data): Media
    {
        return $this->repository->update($media, [
            'title' => $data['title'] ?? $media->title,
            'alt_text' => $data['alt_text'] ?? $media->alt_text,
            'caption' => $data['caption'] ?? $media->caption,
            'description' => $data['description'] ?? $media->description,
        ]);
    }

    public function delete(Media $media): void
    {
        if (filled($media->path) && !Str::startsWith((string) $media->path, ['http://', 'https://', '//'])) {
            Storage::disk($media->disk ?: self::MEDIA_DISK)->delete((string) $media->path);
        }

        $this->repository->delete($media);
    }

    public function distinctDates(): Collection
    {
        return $this->repository->distinctDates();
    }
}
