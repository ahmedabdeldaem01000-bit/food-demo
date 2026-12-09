@extends('web.app')

@section('title', $data->display_name . ' | Foodify')

@section('content')
    @php
        $ingredients = collect($data->display_ingredients)
            ->map(function ($ingredient, $key) {
                if (is_array($ingredient)) {
                    $name = $ingredient['name'] ?? $ingredient['ingredient'] ?? null;
                    $detail = $ingredient['property'] ?? null;
                    return $name ? trim((string) $name . ($detail ? ' · ' . (string) $detail : '')) : null;
                }

                if (! is_scalar($ingredient)) {
                    return null;
                }

                $value = trim((string) $ingredient);
                return $value !== '' ? (is_string($key) ? $key . ': ' : '') . $value : null;
            })
            ->filter()
            ->values();
    @endphp

    <div class="page-container product-detail-page">
        <nav class="breadcrumb" aria-label="{{ __('ui.product.breadcrumb') }}">
            <a href="{{ route('category.index') }}">Menu</a>
            <span aria-hidden="true">/</span>
            @if($data->category)
                <a href="{{ route('category.show', $data->category) }}">{{ $data->category->display_name }}</a>
                <span aria-hidden="true">/</span>
            @endif
            <span aria-current="page">{{ $data->display_name }}</span>
        </nav>

        <article class="product-detail">
            <div class="product-detail__visual">
                <img
                    src="{{ $data->image_url }}"
                    srcset="{{ $data->image_srcset }}"
                    sizes="(max-width: 900px) 100vw, 50vw"
                    alt="{{ $data->display_name }}"
                    fetchpriority="high"
                    decoding="async"
                    width="1000"
                    height="850"
                >
                <span class="product-detail__image-label">{{ __('ui.product.prepared') }}</span>
            </div>
            <div class="product-detail__content">
                @if($data->category)
                    <a href="{{ route('category.show', $data->category) }}" class="eyebrow product-detail__category">{{ $data->category->display_name }}</a>
                @endif
                <p class="product-detail__overline">{{ __('ui.product.favourite') }}</p>
                <h1>{{ $data->display_name }}</h1>
                <p class="product-detail__description">{{ $data->display_description ?: __('ui.product.made_care') }}</p>

                <div class="product-detail__facts">
                    @if(filled($data->kcal))
                        <span><strong>{{ $data->kcal }}</strong><small>{{ __('ui.product.calories') }}</small></span>
                    @endif
                    @if(is_numeric($data->review) && (float) $data->review > 0)
                        <span><strong>★ {{ number_format((float) $data->review, 1) }}</strong><small>{{ __('ui.product.rating') }}</small></span>
                    @endif
                    <span><strong>{{ __('ui.product.fresh') }}</strong><small>{{ __('ui.product.made_order') }}</small></span>
                </div>

                @if($ingredients->isNotEmpty())
                    <div class="product-detail__ingredients">
                        <h2>{{ __('ui.product.ingredients') }}</h2>
                        <ul>
                            @foreach($ingredients as $ingredient)
                                <li>{{ $ingredient }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="product-detail__buy-row">
                    <div class="product-detail__price">
                        <strong>{{ number_format((float) $data->price, 2) }}</strong>
                        <span>EGP</span>
                    </div>
                    @auth
                        <form action="{{ route('cart.add', $data->id) }}" method="POST" data-async-form="cart">
                            @csrf
                            <button type="submit" class="button button--primary button--buy">Add to bag <span aria-hidden="true">↗</span></button>
                        </form>
                    @else
                        <a href="{{ route('login.show') }}" class="button button--primary button--buy">Log in to order <span aria-hidden="true">↗</span></a>
                    @endauth
                </div>
                <p class="product-detail__footnote">{{ __('ui.product.footnote') }}</p>
            </div>
        </article>

        @if($relatedProducts->isNotEmpty())
            <section class="related-section" aria-labelledby="related-heading">
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">{{ __('ui.product.same_lane') }}</p>
                        <h2 id="related-heading" class="section-title">More from {{ $data->category?->display_name ?? 'the menu' }}.</h2>
                    </div>
                    @if($data->category)
                        <a href="{{ route('category.show', $data->category) }}" class="underlined-link">View category <span aria-hidden="true">↗</span></a>
                    @endif
                </div>
                <div class="related-slider-shell" data-swiper-section>
                    <div class="rail-nav related-slider-nav">
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="{{ __('ui.product.previous_related') }}">←</button>
                        <button type="button" class="swiper-nav-button" data-swiper-next aria-label="{{ __('ui.product.next_related') }}">→</button>
                    </div>
                    <div class="swiper food-swiper" data-swiper="products">
                        <div class="swiper-wrapper">
                            @foreach($relatedProducts as $product)
                                <div class="swiper-slide"><x-product-card :product="$product" /></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-pagination rail-pagination" aria-label="{{ __('ui.product.related_pages') }}"></div>
                </div>
            </section>
        @endif

        @if($recommendedProducts->isNotEmpty())
            <section class="related-section related-section--recommendations" aria-labelledby="recommended-heading">
                <div class="section-intro">
                    <p class="eyebrow">{{ __('ui.product.more_try') }}</p>
                    <h2 id="recommended-heading" class="section-title">{{ __('ui.product.might_like') }}</h2>
                </div>
                <div class="related-slider-shell" data-swiper-section>
                    <div class="rail-nav related-slider-nav">
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous recommended dish">←</button>
                        <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next recommended dish">→</button>
                    </div>
                    <div class="swiper food-swiper" data-swiper="products">
                        <div class="swiper-wrapper">
                            @foreach($recommendedProducts as $product)
                                <div class="swiper-slide"><x-product-card :product="$product" badge="Popular pick" /></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-pagination rail-pagination" aria-label="Recommended dishes pages"></div>
                </div>
            </section>
        @endif
    </div>
@endsection
