<?php

declare(strict_types=1);

namespace App\Services\Image;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class ImageOptimizationService
{
    private const DEFAULT_QUALITY = 82;
    private const CACHE_SUBDIR = 'cache/thumbs';

    /**
     * Generate or retrieve an optimized WebP thumbnail URL.
     *
     * @param string|null $pathOrUrl Relative storage path (e.g. 'catalog/products/...'), public URL, or asset path
     * @param int|null $maxWidth Target max width in pixels
     * @param int|null $maxHeight Target max height in pixels
     * @param int $quality WebP compression quality (1-100)
     * @param string $format Target format ('webp', 'jpg', 'png')
     * @return string Public URL of the optimized thumbnail or original/fallback
     */
    public function thumb(
        ?string $pathOrUrl,
        ?int $maxWidth = null,
        ?int $maxHeight = null,
        int $quality = self::DEFAULT_QUALITY,
        string $format = 'webp'
    ): string {
        $defaultPlaceholder = asset('images/placeholder-product.png');

        if (blank($pathOrUrl)) {
            return $defaultPlaceholder;
        }

        // SVG files should be served directly without rasterization
        if (Str::endsWith(strtolower((string) $pathOrUrl), '.svg')) {
            return $this->resolveDirectUrl($pathOrUrl);
        }

        // Resolve the local filesystem path on the public disk
        $localRelativePath = $this->extractStorageRelativePath($pathOrUrl);
        if ($localRelativePath === null) {
            return $this->resolveDirectUrl($pathOrUrl);
        }

        $sourceFullPath = storage_path('app/public/' . ltrim($localRelativePath, '/'));
        if (!file_exists($sourceFullPath) || !is_file($sourceFullPath)) {
            // Check if file is located in public root directory
            $publicPath = public_path(ltrim($localRelativePath, '/'));
            if (file_exists($publicPath) && is_file($publicPath)) {
                $sourceFullPath = $publicPath;
            } else {
                return $this->resolveDirectUrl($pathOrUrl);
            }
        }

        // If GD is not available or dimensions are not specified, return direct URL
        if (!extension_loaded('gd') || ($maxWidth === null && $maxHeight === null)) {
            return $this->resolveDirectUrl($pathOrUrl);
        }

        try {
            $thumbnailUrl = $this->createOrGetThumbnail(
                $sourceFullPath,
                $localRelativePath,
                $maxWidth,
                $maxHeight,
                $quality,
                $format
            );

            return $thumbnailUrl ?: $this->resolveDirectUrl($pathOrUrl);
        } catch (Throwable $e) {
            Log::debug('Image optimization failed for: ' . $pathOrUrl, ['error' => $e->getMessage()]);
            return $this->resolveDirectUrl($pathOrUrl);
        }
    }

    /**
     * Process an image file and save its optimized thumbnail to storage.
     */
    private function createOrGetThumbnail(
        string $sourceFullPath,
        string $localRelativePath,
        ?int $maxWidth,
        ?int $maxHeight,
        int $quality,
        string $format
    ): ?string {
        $fileMtime = filemtime($sourceFullPath) ?: 0;
        $fileSize = filesize($sourceFullPath) ?: 0;

        $targetExt = strtolower($format) === 'png' ? 'png' : 'webp';
        $dimensionsKey = ($maxWidth ?? 'auto') . 'x' . ($maxHeight ?? 'auto');
        $hash = substr(md5($localRelativePath . '_' . $fileMtime . '_' . $fileSize . '_' . $quality . '_v3'), 0, 16);
        $baseName = pathinfo($localRelativePath, PATHINFO_FILENAME);
        $slugName = Str::slug(substr($baseName, 0, 40)) ?: 'img';

        $thumbRelativePath = self::CACHE_SUBDIR . '/' . $dimensionsKey . '/' . $slugName . '-' . $hash . '.' . $targetExt;
        $thumbFullPath = storage_path('app/public/' . $thumbRelativePath);

        // If thumbnail already exists and is newer than source, return its URL immediately
        if (file_exists($thumbFullPath) && filesize($thumbFullPath) > 0) {
            return asset('storage/' . $thumbRelativePath);
        }

        // Ensure destination folder exists
        $thumbDir = dirname($thumbFullPath);
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        // Read source image dimensions & type
        $imageInfo = @getimagesize($sourceFullPath);
        if (!$imageInfo) {
            return null;
        }

        [$origWidth, $origHeight, $imageType] = $imageInfo;
        if ($origWidth <= 0 || $origHeight <= 0) {
            return null;
        }

        // Load source image into GD
        $srcImage = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourceFullPath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourceFullPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourceFullPath) : null,
            IMAGETYPE_GIF => @imagecreatefromgif($sourceFullPath),
            default => null,
        };

        if (!$srcImage) {
            return null;
        }

        // Auto-trim redundant outer white borders if present so book covers fill the frame
        if (function_exists('imagecropauto')) {
            $trimmed = @imagecropauto($srcImage, IMG_CROP_THRESHOLD, 0.05, 0xFFFFFF);
            if ($trimmed === false) {
                $trimmed = @imagecropauto($srcImage, IMG_CROP_WHITE);
            }
            if ($trimmed !== false && imagesx($trimmed) > 20 && imagesy($trimmed) > 20) {
                if ($trimmed !== $srcImage) {
                    if (PHP_VERSION_ID < 80500) {
                        @imagedestroy($srcImage);
                    }
                    $srcImage = $trimmed;
                    $origWidth = imagesx($srcImage);
                    $origHeight = imagesy($srcImage);
                }
            }
        }

        // Calculate target dimensions preserving aspect ratio
        [$newWidth, $newHeight] = $this->calculateTargetDimensions(
            $origWidth,
            $origHeight,
            $maxWidth,
            $maxHeight
        );

        // Create truecolor canvas for resized image
        $dstImage = imagecreatetruecolor($newWidth, $newHeight);
        if (!$dstImage) {
            if (PHP_VERSION_ID < 80500) {
                @imagedestroy($srcImage);
            }
            return null;
        }

        // Preserve alpha transparency for WebP and PNG
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);
        $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
        imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);

        // High quality bicubic resampling
        imagecopyresampled(
            $dstImage,
            $srcImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $origWidth,
            $origHeight
        );

        // Save optimized WebP or PNG
        $saved = false;
        if ($targetExt === 'webp' && function_exists('imagewebp')) {
            imagealphablending($dstImage, true);
            $saved = @imagewebp($dstImage, $thumbFullPath, $quality);
        } elseif ($targetExt === 'png') {
            $saved = @imagepng($dstImage, $thumbFullPath, 8);
        } else {
            $saved = @imagejpeg($dstImage, $thumbFullPath, $quality);
        }

        // Free GD memory
        imagedestroy($srcImage);
        imagedestroy($dstImage);

        if ($saved && file_exists($thumbFullPath)) {
            return asset('storage/' . $thumbRelativePath);
        }

        return null;
    }

    /**
     * Calculate proportionally constrained dimensions.
     */
    private function calculateTargetDimensions(
        int $origWidth,
        int $origHeight,
        ?int $maxWidth,
        ?int $maxHeight
    ): array {
        if ($maxWidth !== null && $maxHeight !== null) {
            $ratioW = $maxWidth / $origWidth;
            $ratioH = $maxHeight / $origHeight;
            $scale = min($ratioW, $ratioH, 1.0); // Never upscale beyond original

            $newWidth = max(1, (int) round($origWidth * $scale));
            $newHeight = max(1, (int) round($origHeight * $scale));

            return [$newWidth, $newHeight];
        }

        if ($maxWidth !== null) {
            if ($origWidth <= $maxWidth) {
                return [$origWidth, $origHeight];
            }
            $scale = $maxWidth / $origWidth;
            return [$maxWidth, max(1, (int) round($origHeight * $scale))];
        }

        if ($maxHeight !== null) {
            if ($origHeight <= $maxHeight) {
                return [$origWidth, $origHeight];
            }
            $scale = $maxHeight / $origHeight;
            return [max(1, (int) round($origWidth * $scale)), $maxHeight];
        }

        return [$origWidth, $origHeight];
    }

    /**
     * Extract storage relative path from URL or file string.
     */
    private function extractStorageRelativePath(string $pathOrUrl): ?string
    {
        $clean = trim($pathOrUrl);

        if (Str::startsWith($clean, ['http://', 'https://'])) {
            $parsedPath = parse_url($clean, PHP_URL_PATH);
            if ($parsedPath && Str::contains($parsedPath, '/storage/')) {
                return Str::after($parsedPath, '/storage/');
            }
            return null;
        }

        if (Str::startsWith($clean, '/storage/')) {
            return Str::after($clean, '/storage/');
        }

        if (Str::startsWith($clean, 'storage/')) {
            return Str::after($clean, 'storage/');
        }

        return ltrim($clean, '/');
    }

    /**
     * Return direct asset/storage URL for non-processable files.
     */
    private function resolveDirectUrl(string $pathOrUrl): string
    {
        if (blank($pathOrUrl)) {
            return asset('images/placeholder-product.png');
        }

        if (Str::startsWith($pathOrUrl, ['http://', 'https://', '//'])) {
            return $pathOrUrl;
        }

        if (Str::startsWith($pathOrUrl, ['/storage/', 'storage/'])) {
            return asset(ltrim($pathOrUrl, '/'));
        }

        if (Str::startsWith($pathOrUrl, ['/images/', 'images/', '/themes/', 'themes/', '/assets/', 'assets/'])) {
            return asset(ltrim($pathOrUrl, '/'));
        }

        return Storage::disk('public')->url(ltrim($pathOrUrl, '/'));
    }

    /**
     * Store and automatically optimize an uploaded file on disk.
     *
     * @param UploadedFile $file The uploaded file from request
     * @param string $folder Relative destination folder (e.g. 'catalog/products/2026/10', 'authors', 'media/2026/10')
     * @param string $disk Storage disk (default 'public')
     * @param int|null $maxWidth Maximum width constraint (default 1600)
     * @param int|null $maxHeight Maximum height constraint (default 1600)
     * @param int $quality WebP compression quality (default 85)
     * @param string $format Target format ('webp', 'png', 'jpg')
     * @return array{
     *     path: string,
     *     file_name: string,
     *     original_name: string,
     *     mime_type: string,
     *     size_bytes: int,
     *     width: ?int,
     *     height: ?int
     * }
     */
    public function optimizeAndStore(
        UploadedFile $file,
        string $folder,
        string $disk = 'public',
        ?int $maxWidth = 1600,
        ?int $maxHeight = 1600,
        int $quality = 85,
        string $format = 'webp'
    ): array {
        $folder = trim($folder, '/');
        $originalName = $file->getClientOriginalName();
        $originalExt = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $safeSlug = Str::slug(substr($baseName, 0, 50)) ?: 'image';
        $randomSuffix = Str::lower(Str::random(6));

        $mimeType = (string) $file->getMimeType();
        $isSvg = $originalExt === 'svg' || $mimeType === 'image/svg+xml';
        $isIco = $originalExt === 'ico' || $mimeType === 'image/x-icon' || $mimeType === 'image/vnd.microsoft.icon';
        $isRasterImage = str_starts_with($mimeType, 'image/') && !$isSvg && !$isIco;

        // If non-image or vector SVG/ICO or GD not loaded, store normally
        if (!$isRasterImage || !extension_loaded('gd')) {
            $fileName = $safeSlug . '-' . $randomSuffix . '.' . $originalExt;
            $path = $file->storeAs($folder, $fileName, $disk);

            $width = null;
            $height = null;
            if ($isSvg || $isRasterImage) {
                $info = @getimagesize($file->getRealPath());
                if (is_array($info)) {
                    $width = (int) $info[0];
                    $height = (int) $info[1];
                }
            }

            return [
                'path' => (string) $path,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'size_bytes' => $file->getSize() ?: 0,
                'width' => $width,
                'height' => $height,
            ];
        }

        try {
            $realPath = $file->getRealPath();
            $imageInfo = @getimagesize($realPath);

            if (!$imageInfo) {
                throw new \RuntimeException('Unable to read image dimensions');
            }

            [$origWidth, $origHeight, $imageType] = $imageInfo;

            $srcImage = match ($imageType) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
                IMAGETYPE_PNG => @imagecreatefrompng($realPath),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : null,
                IMAGETYPE_GIF => @imagecreatefromgif($realPath),
                default => null,
            };

            if (!$srcImage) {
                throw new \RuntimeException('GD could not create image resource');
            }

            // Calculate scaled dimensions (never upscale)
            [$targetWidth, $targetHeight] = $this->calculateTargetDimensions(
                $origWidth,
                $origHeight,
                $maxWidth,
                $maxHeight
            );

            // Determine destination extension & mime type
            $targetExt = (strtolower($format) === 'webp' && function_exists('imagewebp')) ? 'webp' : $originalExt;
            $targetMime = $targetExt === 'webp' ? 'image/webp' : ($mimeType ?: 'image/jpeg');
            $fileName = $safeSlug . '-' . $randomSuffix . '.' . $targetExt;
            $destinationPath = $folder . '/' . $fileName;

            // Create truecolor canvas
            $dstImage = imagecreatetruecolor($targetWidth, $targetHeight);
            if (!$dstImage) {
                imagedestroy($srcImage);
                throw new \RuntimeException('GD could not allocate canvas');
            }

            // Preserve alpha transparency for PNG and WebP
            imagealphablending($dstImage, false);
            imagesavealpha($dstImage, true);
            $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
            imagefilledrectangle($dstImage, 0, 0, $targetWidth, $targetHeight, $transparent);

            // Resample smoothly
            imagecopyresampled(
                $dstImage,
                $srcImage,
                0,
                0,
                0,
                0,
                $targetWidth,
                $targetHeight,
                $origWidth,
                $origHeight
            );

            // Buffer image output
            ob_start();
            if ($targetExt === 'webp' && function_exists('imagewebp')) {
                imagealphablending($dstImage, true);
                imagewebp($dstImage, null, $quality);
            } elseif ($targetExt === 'png') {
                imagepng($dstImage, null, 8);
            } else {
                imagejpeg($dstImage, null, $quality);
            }
            $imageBinary = (string) ob_get_clean();

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            if (empty($imageBinary)) {
                throw new \RuntimeException('Image buffer was empty');
            }

            // Write to target storage disk
            $stored = Storage::disk($disk)->put($destinationPath, $imageBinary);
            if (!$stored) {
                throw new \RuntimeException('Storage write failed');
            }

            $sizeBytes = strlen($imageBinary);

            return [
                'path' => $destinationPath,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'mime_type' => $targetMime,
                'size_bytes' => $sizeBytes,
                'width' => $targetWidth,
                'height' => $targetHeight,
            ];
        } catch (Throwable $e) {
            Log::warning('Image optimization on upload failed, falling back to standard store: ' . $e->getMessage());

            $fileName = $safeSlug . '-' . $randomSuffix . '.' . $originalExt;
            $path = $file->storeAs($folder, $fileName, $disk);

            return [
                'path' => (string) $path,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'size_bytes' => $file->getSize() ?: 0,
                'width' => null,
                'height' => null,
            ];
        }
    }

    /**
     * Store and optimize an uploaded file, returning just the relative path.
     */
    public function storeOptimized(
        UploadedFile $file,
        string $folder,
        string $disk = 'public',
        ?int $maxWidth = 1600,
        ?int $maxHeight = 1600,
        int $quality = 85,
        string $format = 'webp'
    ): string {
        $result = $this->optimizeAndStore(
            $file,
            $folder,
            $disk,
            $maxWidth,
            $maxHeight,
            $quality,
            $format
        );

        return $result['path'];
    }
}
