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
            return $this->remoteVariant($value, 960);
        }

        $path = $this->normalizePath($value);
        $optimized = $this->localVariant($path, 960);

        if ($optimized !== null) {
            return asset($optimized);
        }

        if ($path !== '' && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if ($path !== '' && is_file(public_path($path))) {
            return asset($path);
        }

        return asset($fallback);
    }

    public function srcset(?string $value, string $fallback): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return asset($fallback).' 960w';
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            if ($this->isUnsplashImage($value)) {
                return collect([480, 960, 1440])
                    ->map(fn (int $width): string => $this->remoteVariant($value, $width).' '.$width.'w')
                    ->implode(', ');
            }

            if ($this->isWikimediaThumbnail($value)) {
                return collect([480, 960, 1280])
                    ->map(fn (int $width): string => $this->remoteVariant($value, $width).' '.$width.'w')
                    ->implode(', ');
            }

            return $value.' 960w';
        }

        $variants = $this->availableLocalVariants($value)
            ->map(fn (array $variant): string => asset($variant['path']).' '.$variant['width'].'w');

        if ($variants->isNotEmpty()) {
            return $variants->implode(', ');
        }

        return $this->resolve($value, $fallback).' 960w';
    }

    private function normalizePath(string $value): string
    {
        $path = ltrim(str_replace('\\', '/', $value), '/');

        foreach (['storage/', 'public/'] as $prefix) {
            while (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
            }
        }

        return $path;
    }

    private function localVariant(string $path, int $desiredWidth): ?string
    {
        $variants = $this->availableLocalVariants($path);

        if ($variants->isEmpty()) {
            return null;
        }

        $exact = $variants->firstWhere('width', $desiredWidth);
        if ($exact !== null) {
            return $exact['path'];
        }

        $larger = $variants->first(fn (array $variant): bool => $variant['width'] > $desiredWidth);

        return ($larger ?? $variants->last())['path'];
    }

    /** @return \Illuminate\Support\Collection<int, array{path: string, width: int}> */
    private function availableLocalVariants(string $value): \Illuminate\Support\Collection
    {
        $path = $this->normalizePath($value);
        $directory = match (true) {
            str_starts_with($path, 'images/products/') => 'products',
            str_starts_with($path, 'images/categories/') => 'categories',
            default => null,
        };

        if ($directory === null) {
            return collect();
        }

        $filename = pathinfo($path, PATHINFO_FILENAME);
        $pattern = public_path("images/{$directory}/{$filename}-*.webp");
        $files = glob($pattern) ?: [];

        return collect($files)
            ->map(function (string $file) use ($directory, $filename): ?array {
                if (preg_match('/-(\d+)\.webp$/', $file, $matches) !== 1) {
                    return null;
                }

                $width = (int) $matches[1];

                return [
                    'path' => "images/{$directory}/{$filename}-{$width}.webp",
                    'width' => $width,
                ];
            })
            ->filter()
            ->sortBy('width')
            ->values();
    }

    private function isUnsplashImage(string $url): bool
    {
        return strtolower((string) parse_url($url, PHP_URL_HOST)) === 'images.unsplash.com';
    }

    private function isWikimediaThumbnail(string $url): bool
    {
        return strtolower((string) parse_url($url, PHP_URL_HOST)) === 'thumb.wikimedia.org';
    }

    private function remoteVariant(string $url, int $width): string
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($host === 'images.unsplash.com') {
            parse_str((string) ($parts['query'] ?? ''), $query);
            $query['auto'] = 'format';
            $query['fm'] = 'webp';
            $query['w'] = (string) $width;
            $query['q'] = '76';
            unset($query['ixid'], $query['ixlib']);

            return ($parts['scheme'] ?? 'https').'://'.$host.($parts['path'] ?? '')
                .'?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }

        if ($host === 'thumb.wikimedia.org') {
            $path = preg_replace(
                '~/(?:\d+)px-([^/]+)$~',
                '/'.$width.'px-$1',
                (string) ($parts['path'] ?? ''),
            );

            return ($parts['scheme'] ?? 'https').'://'.$host.($path ?: ($parts['path'] ?? ''));
        }

        return $url;
    }
}
