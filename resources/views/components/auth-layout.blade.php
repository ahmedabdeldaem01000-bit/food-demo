@props(['eyebrow', 'title', 'description'])
<div class="page-container auth-layout">
    <aside class="auth-story" aria-label="{{ __('ui.auth.kitchen') }}">
        <img src="{{ asset('images/products/image7-960.webp') }}" alt="{{ __('ui.auth.kitchen_alt') }}" loading="lazy" decoding="async" width="960" height="1440">
        <div class="auth-story__shade"></div>
        <a href="{{ route('home.index') }}" class="auth-story__brand">
            <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="38" height="38">
            <span>foodify<span>.</span></span>
        </a>
        <div class="auth-story__copy">
            <span>{{ __('ui.auth.story_eyebrow') }}</span>
            <p>{{ __('ui.auth.story_one') }}<br><em>{{ __('ui.auth.story_two') }}</em></p>
        </div>
        <span class="auth-story__bottom">{{ __('ui.auth.story_bottom') }}</span>
    </aside>
    <section class="auth-panel" aria-labelledby="auth-heading">
        <a href="{{ route('home.index') }}" class="auth-mobile-brand">
            <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="36" height="36">
            <span>foodify<span>.</span></span>
        </a>
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 id="auth-heading">{{ $title }}</h1>
        <p class="auth-panel__description">{{ $description }}</p>
        <div class="auth-panel__form">{{ $slot }}</div>
    </section>
</div>
