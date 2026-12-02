<?php

declare(strict_types=1);

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class PublicImageStorage
{
    public function store(UploadedFile $image, string $directory, int $maxDimension): string
    {
        $path = $image->store($directory, 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The uploaded image could not be stored.');
        }

        $this->optimize($path, $maxDimension);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path === null || trim($path) === '') {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    private function optimize(string $path, int $maxDimension): void
    {
        if (
            ! extension_loaded('gd')
            || config('filesystems.disks.public.driver') !== 'local'
            || $maxDimension < 1
        ) {
            return;
        }

        $disk = Storage::disk('public');
        $absolutePath = $disk->path($path);
        $imageInfo = @getimagesize($absolutePath);

        if ($imageInfo === false) {
            return;
        }

        $width = (int) ($imageInfo[0] ?? 0);
        $height = (int) ($imageInfo[1] ?? 0);
        $mimeType = (string) ($imageInfo['mime'] ?? '');

        if ($width < 1 || $height < 1 || ! $this->hasEnoughMemory($width, $height)) {
            return;
        }

        if (! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return;
        }

        if ($mimeType === 'image/webp' && ! function_exists('imagewebp')) {
            return;
        }

        $contents = @file_get_contents($absolutePath);

        if ($contents === false) {
            return;
        }

        $source = @imagecreatefromstring($contents);
        unset($contents);

        if (! $source instanceof \GdImage) {
            return;
        }

        $scale = min(1, $maxDimension / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));
        $optimized = imagecreatetruecolor($targetWidth, $targetHeight);

        if (! $optimized instanceof \GdImage) {
            imagedestroy($source);

            return;
        }

        $temporaryPath = null;

        try {
            if (in_array($mimeType, ['image/png', 'image/webp'], true)) {
                imagealphablending($optimized, false);
                imagesavealpha($optimized, true);
                imagefill(
                    $optimized,
                    0,
                    0,
                    imagecolorallocatealpha($optimized, 0, 0, 0, 127)
                );
            }

            imagecopyresampled(
                $optimized,
                $source,
                0,
                0,
                0,
                0,
                $targetWidth,
                $targetHeight,
                $width,
                $height
            );

            $temporaryPath = tempnam(dirname($absolutePath), 'image-optimized-');

            if ($temporaryPath === false) {
                $temporaryPath = null;

                return;
            }

            $saved = match ($mimeType) {
                'image/jpeg' => $this->saveJpeg($optimized, $temporaryPath),
                'image/png' => imagepng(
                    $optimized,
                    $temporaryPath,
                    (int) config('media.images.png_compression', 8)
                ),
                'image/webp' => imagewebp(
                    $optimized,
                    $temporaryPath,
                    (int) config('media.images.webp_quality', 80)
                ),
                default => false,
            };

            $optimizedSize = is_file($temporaryPath) ? filesize($temporaryPath) : false;
            $originalSize = filesize($absolutePath);

            if (
                $saved
                && $optimizedSize !== false
                && $originalSize !== false
                && $optimizedSize < $originalSize
            ) {
                copy($temporaryPath, $absolutePath);
            }
        } finally {
            if ($temporaryPath !== null && is_file($temporaryPath)) {
                unlink($temporaryPath);
            }

            imagedestroy($source);
            imagedestroy($optimized);
        }
    }

    private function saveJpeg(\GdImage $image, string $path): bool
    {
        imageinterlace($image, true);

        return imagejpeg(
            $image,
            $path,
            (int) config('media.images.jpeg_quality', 82)
        );
    }

    private function hasEnoughMemory(int $width, int $height): bool
    {
        $limit = $this->memoryLimitInBytes((string) ini_get('memory_limit'));

        if ($limit === null) {
            return true;
        }

        // Resampling holds both the decoded source and the target image in memory.
        $estimatedBytes = ($width * $height * 8) + (16 * 1024 * 1024);

        return memory_get_usage(true) + $estimatedBytes < $limit;
    }

    private function memoryLimitInBytes(string $memoryLimit): ?int
    {
        $memoryLimit = trim($memoryLimit);

        if ($memoryLimit === '' || $memoryLimit === '-1') {
            return null;
        }

        if (! preg_match('/^(\d+(?:\.\d+)?)\s*([KMG]?)$/i', $memoryLimit, $matches)) {
            return null;
        }

        $bytes = (float) $matches[1];
        $unit = strtoupper($matches[2] ?? '');

        return (int) ($bytes * match ($unit) {
            'G' => 1024 ** 3,
            'M' => 1024 ** 2,
            'K' => 1024,
            default => 1,
        });
    }
}
