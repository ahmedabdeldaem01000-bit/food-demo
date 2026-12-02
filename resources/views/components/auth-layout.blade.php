@props(['eyebrow', 'title', 'description'])
<div class="page-container auth-layout">
    <aside class="auth-story" aria-label="Foodify kitchen">
        <img src="{{ asset('storage/images/products/image7.jpg') }}" alt="Freshly prepared food on a table" loading="lazy">
        <div class="auth-story__shade"></div>
        <a href="{{ route('home.index') }}" class="auth-story__brand">
            <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="38" height="38">
            <span>foodify<span>.</span></span>
        </a>
        <div class="auth-story__copy">
            <span>GOOD FOOD, GOOD COMPANY</span>
            <p>There is always<br><em>room at our table.</em></p>
        </div>
        <span class="auth-story__bottom">FRESHLY PREPARED · ALWAYS WITH CARE</span>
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
