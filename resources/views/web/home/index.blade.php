@extends('web.app')

@section('title', __('ui.home.title'))

@section('content')
    <div class="home-page">
        @if($data['heroSlides']->isNotEmpty())
            <section class="home-hero-slider page-container" aria-label="{{ __('ui.home.featured') }}" data-swiper-section>
                <div class="swiper home-hero-slider__swiper" data-swiper="hero" data-swiper-autoplay="true">
                    <div class="swiper-wrapper">
                        @foreach($data['heroSlides'] as $index => $product)
                            <article class="swiper-slide home-hero-slide">
                                @php
                                    $heroSrcset = collect(explode(', ', $product['srcset'] ?? ''))
                                        ->map(function (string $candidate): ?string {
                                            $parts = explode(' ', $candidate, 2);
                                            if (count($parts) !== 2) {
                                                return null;
                                            }

                                            return asset($parts[0]).' '.$parts[1];
                                        })
                                        ->filter()
                                        ->implode(', ');
                                @endphp
                                <img
                                    class="home-hero-slide__image"
                                    src="{{ asset($product['image']) }}"
                                    srcset="{{ $heroSrcset }}"
                                    sizes="100vw"
                                    alt="{{ $product['alt'] }}"
                                    @if($index === 0) fetchpriority="high" loading="eager" @else loading="lazy" @endif
                                    decoding="async"
                                    width="1440"
                                    height="960"
                                >
                                <div class="home-hero-slide__scrim" aria-hidden="true"></div>
                                <div class="home-hero-slide__content">
                                    <span class="home-hero-slide__eyebrow">
                                        <span class="home-hero-slide__eyebrow-dot"></span>
                                        {{ $product['eyebrow'] }}
                                    </span>
                                    <p class="home-hero-slide__kicker">{{ __('ui.home.kicker') }}</p>
                                    <h1>{{ $product['heading'] }}<br><em>{{ $product['highlight'] }}</em></h1>
                                    <p class="home-hero-slide__description">{{ $product['description'] }}</p>
                                    <div class="home-hero-slide__actions">
                                        <a href="{{ route('category.index') }}" class="button button--primary home-hero-slide__cta">
                                            {{ __('ui.home.explore') }} <span aria-hidden="true">↗</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="home-hero-slide__dish-tag">
                                    <span class="home-hero-slide__dish-mark" aria-hidden="true">✳</span>
                                    <span>
                                        <small>{{ $product['tagline'] }}</small>
                                        <strong>{{ $product['dish'] }}</strong>
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="home-hero-slider__footer">
                    <p><span data-slide-current>01</span> / <strong>{{ str_pad((string) $data['heroSlides']->count(), 2, '0', STR_PAD_LEFT) }}</strong> <i>{{ __('ui.home.swipe') }}</i></p>
                    <div class="home-hero-slider__controls">
                        <div class="swiper-pagination home-hero-slider__pagination" aria-label="{{ __('ui.home.choose_dish') }}"></div>
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="{{ __('ui.home.previous_dish') }}">←</button>
                        <button type="button" class="swiper-nav-button swiper-nav-button--dark" data-swiper-next aria-label="{{ __('ui.home.next_dish') }}">→</button>
                    </div>
                </div>
            </section>
        @else
            <section class="home-empty-hero page-container">
                <p class="eyebrow">{{ __('ui.home.good_food') }}</p>
                <h1>Something delicious is <em>on its way.</em></h1>
                <a href="{{ route('category.index') }}" class="button button--primary">{{ __('ui.home.explore') }} <span aria-hidden="true">↗</span></a>
            </section>
        @endif

        <section class="home-promises page-container" aria-label="{{ __('ui.home.difference') }}">
            <div class="home-promise"><span aria-hidden="true">✳</span><div><strong>{{ __('ui.home.made_fresh') }}</strong><small>{{ __('ui.home.prepared_care') }}</small></div></div>
            <div class="home-promise"><span aria-hidden="true">♡</span><div><strong>{{ __('ui.home.made_enjoy') }}</strong><small>{{ __('ui.home.worth_slowing') }}</small></div></div>
            <div class="home-promise"><span aria-hidden="true">↗</span><div><strong>{{ __('ui.home.easy_order') }}</strong><small>{{ __('ui.home.favourites_taps') }}</small></div></div>
        </section>

        @if($data['offers']->isNotEmpty())
            <section class="page-container home-rail-section offers-section" aria-labelledby="offers-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">{{ __('ui.home.offers_eyebrow') }}</p>
                        <h2 id="offers-heading" class="section-title">{{ __('ui.home.offers_title') }}</h2>
                    </div>
                    <div class="rail-heading-actions">
                        <p class="section-intro__aside">{{ __('ui.home.offers_copy') }}</p>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="{{ __('ui.home.previous_offer') }}">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="{{ __('ui.home.next_offer') }}">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper offer-swiper" data-swiper="offers">
                    <div class="swiper-wrapper">
                        @foreach($data['offers'] as $offer)
                            <article class="offer-card swiper-slide">
                                <div class="offer-card__value">
                                    <strong>{{ number_format((float) $offer->value, 0) }}{{ $offer->type === 'percentage' ? '%' : '' }}</strong>
                                    <span>{{ $offer->type === 'percentage' ? __('ui.home.off') : __('ui.home.egp_off') }}</span>
                                </div>
                                <div class="offer-card__details">
                                    <span class="offer-card__eyebrow">{{ $offer->name }}</span>
                                    <h3>{{ $offer->description ?: __('ui.home.saving') }}</h3>
                                    <div class="offer-card__code-row">
                                        <code>{{ $offer->code }}</code>
                                        <button type="button" data-copy-text="{{ $offer->code }}" class="text-action">{{ __('ui.home.copy') }}</button>
                                    </div>
                                    @if((float) $offer->minimum_order_amount > 0)
                                        <small>{{ __('ui.home.on_orders_over', ['amount' => number_format((float) $offer->minimum_order_amount, 2)]) }}</small>
                                    @endif
                                </div>
                                <span class="offer-card__seal" aria-hidden="true">FOODIFY<br>FAVORITE</span>
                            </article>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="{{ __('ui.home.offer_pages') }}"></div>
            </section>
        @endif

        @if($data['sectionsWithProducts']->isNotEmpty())
            <section class="page-container home-rail-section categories-section" aria-labelledby="categories-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">{{ __('ui.home.find_delicious') }}</p>
                        <h2 id="categories-heading" class="section-title">{{ __('ui.home.food_mood') }}</h2>
                    </div>
                    <div class="rail-heading-actions">
                        <a href="{{ route('category.index') }}" class="underlined-link">{{ __('ui.home.all_categories') }} <span aria-hidden="true">↗</span></a>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="{{ __('ui.home.previous_category') }}">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="{{ __('ui.home.next_category') }}">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper category-swiper" data-swiper="categories">
                    <div class="swiper-wrapper">
                        @foreach($data['sectionsWithProducts'] as $category)
                            <a href="{{ route('category.show', $category) }}" class="category-tile swiper-slide">
                                <span class="category-tile__image"><img src="{{ $category->image_url }}" srcset="{{ $category->image_srcset }}" sizes="(max-width: 640px) 70vw, 240px" alt="{{ $category->display_name }}" loading="lazy" decoding="async" width="420" height="320"></span>
                                <span class="category-tile__meta">
                                    <strong>{{ $category->display_name }}</strong>
                                    <small>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('dish', $category->products_count) }}</small>
                                </span>
                                <span class="category-tile__arrow" aria-hidden="true">↗</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="{{ __('ui.home.category_pages') }}"></div>
            </section>
        @endif

        @if($data['best_selling']->isNotEmpty())
            <section class="popular-section" aria-labelledby="popular-heading" data-swiper-section>
                <div class="page-container home-rail-section">
                    <div class="section-intro section-intro--split">
                        <div>
                            <p class="eyebrow">{{ __('ui.home.loved_regulars') }}</p>
                            <h2 id="popular-heading" class="section-title">{{ __('ui.home.crowd_favourites') }}</h2>
                        </div>
                        <div class="rail-heading-actions">
                            <a href="{{ route('category.index') }}" class="underlined-link">{{ __('ui.home.see_menu') }} <span aria-hidden="true">↗</span></a>
                            <div class="rail-nav">
                                <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous best seller">←</button>
                                <button type="button" class="swiper-nav-button swiper-nav-button--dark" data-swiper-next aria-label="Next best seller">→</button>
                            </div>
                        </div>
                    </div>
                    <div class="swiper food-swiper" data-swiper="products">
                        <div class="swiper-wrapper">
                            @foreach($data['best_selling'] as $product)
                                <div class="swiper-slide"><x-product-card :product="$product" badge="Best seller" /></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-pagination rail-pagination" aria-label="Best seller pages"></div>
                </div>
            </section>
        @endif

        <section class="food-story page-container" aria-labelledby="food-story-heading">
            <div class="food-story__visual">
                <img src="{{ asset('images/products/image9-960.webp') }}" alt="{{ __('ui.home.food_story_alt') }}" loading="lazy" decoding="async">
                <span class="food-story__sticker"><strong>GOOD</strong><small>food<br>good mood</small></span>
                <span class="food-story__caption">A little more flavour in your everyday.</span>
            </div>
            <div class="food-story__copy">
                <p class="eyebrow">{{ __('ui.home.story_kicker') }}</p>
                <h2 id="food-story-heading">{{ __('ui.home.story_title') }}</h2>
                <p>{{ __('ui.home.story_copy') }}</p>
                <div class="food-story__notes">
                    <span><b>01</b> Thoughtful picks</span>
                    <span><b>02</b> Big, happy flavours</span>
                    <span><b>03</b> Simple ordering</span>
                </div>
                <a href="{{ route('category.index') }}" class="button button--primary">Find your next favourite <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        @if($data['top_rated']->isNotEmpty())
            <section class="page-container home-rail-section rated-section" aria-labelledby="rated-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">{{ __('ui.home.extra_love') }}</p>
                        <h2 id="rated-heading" class="section-title">{{ __('ui.home.dishes_talk') }}</h2>
                    </div>
                    <div class="rail-nav">
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous top rated dish">←</button>
                        <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next top rated dish">→</button>
                    </div>
                </div>
                <div class="swiper food-swiper" data-swiper="products">
                    <div class="swiper-wrapper">
                        @foreach($data['top_rated'] as $product)
                            <div class="swiper-slide"><x-product-card :product="$product" badge="Top rated" /></div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Top rated pages"></div>
            </section>
        @endif

        @if($data['latest']->isNotEmpty())
            <section class="page-container home-rail-section latest-section" aria-labelledby="latest-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">{{ __('ui.home.new_menu') }}</p>
                        <h2 id="latest-heading" class="section-title">{{ __('ui.home.something_new') }}</h2>
                    </div>
                    <div class="rail-heading-actions">
                        <span class="section-intro__aside">{{ __('ui.home.fresh_ideas') }}</span>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous new dish">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next new dish">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper food-swiper" data-swiper="products">
                    <div class="swiper-wrapper">
                        @foreach($data['latest'] as $product)
                            <div class="swiper-slide"><x-product-card :product="$product" badge="New on the menu" /></div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Latest dishes pages"></div>
            </section>
        @endif

        <section class="closing-note page-container" aria-label="{{ __('ui.home.difference') }}">
            <span class="closing-note__ornament" aria-hidden="true">✳</span>
            <p class="eyebrow">{{ __('ui.home.meal_changes') }}</p>
            <h2>{{ __('ui.home.come_hungry') }}</h2>
            <a href="{{ route('category.index') }}" class="underlined-link">Find your next favourite <span aria-hidden="true">↗</span></a>
        </section>
    </div>
@endsection
