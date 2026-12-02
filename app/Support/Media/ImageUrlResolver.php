<?php

declare(strict_types=1);

namespace App\Support\Media;

use Illuminate\Support\Facades\Storage;

final class ImageUrlResolver
{
    public function resolve(?string $value, string $fallback): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return asset($fallback);
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        $path = ltrim(str_replace('\\', '/', $value), '/');

        foreach (['storage/', 'public/'] as $prefix) {
            while (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
            }
        }

        if ($path !== '' && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if ($path !== '' && is_file(public_path($path))) {
            return asset($path);
        }

        return asset($fallback);
    }
}
