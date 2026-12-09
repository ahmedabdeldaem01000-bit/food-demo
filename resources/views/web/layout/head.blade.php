<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8f5ed" data-theme-color>
    <script>
        (() => {
            let stored = null;
            try { stored = localStorage.getItem('foodify-theme'); } catch (_) {}
            const systemDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches ?? false;
            const theme = stored === 'dark' || stored === 'light' ? stored : (systemDark ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
            document.documentElement.dataset.themePreference = stored ? 'manual' : 'system';
        })();
    </script>
    <meta name="description" content="{{ __('ui.layout.meta_description') }}">
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="preconnect" href="https://thumb.wikimedia.org" crossorigin>
    @if(request()->routeIs('home', 'home.index'))
        @php
            $heroPreload = config('storefront.home_hero_slides.0');
            $heroPreloadSrcset = collect(explode(', ', $heroPreload['srcset'] ?? ''))
                ->map(function (string $candidate): ?string {
                    $parts = explode(' ', $candidate, 2);
                    return count($parts) === 2 ? asset($parts[0]).' '.$parts[1] : null;
                })
                ->filter()
                ->implode(', ');
        @endphp
        <link rel="preload" as="image" href="{{ asset($heroPreload['image']) }}" imagesrcset="{{ $heroPreloadSrcset }}" imagesizes="100vw" fetchpriority="high">
    @endif
    <title>@yield('title', __('ui.home.title'))</title>
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen antialiased">
