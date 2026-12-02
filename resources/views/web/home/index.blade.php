@extends('web.app')

@section('title', 'Foodify | Good food, good mood')

@section('content')
    <div class="home-page">
        @if($data['heroSlides']->isNotEmpty())
            <section class="home-hero-slider page-container" aria-label="Foodify featured dishes" data-swiper-section>
                <div class="swiper home-hero-slider__swiper" data-swiper="hero" data-swiper-autoplay="true">
                    <div class="swiper-wrapper">
                        @foreach($data['heroSlides'] as $index => $product)
                            <article class="swiper-slide home-hero-slide">
                                <img
                                    class="home-hero-slide__image"
                                    src="{{ asset($product['image']) }}"
                                    alt="{{ $product['alt'] }}"
                                    @if($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                    decoding="async"
                                >
                                <div class="home-hero-slide__scrim" aria-hidden="true"></div>
                                <div class="home-hero-slide__content">
                                    <span class="home-hero-slide__eyebrow">
                                        <span class="home-hero-slide__eyebrow-dot"></span>
                                        {{ $product['eyebrow'] }}
                                    </span>
                                    <p class="home-hero-slide__kicker">FOOD THAT MAKES THE MOMENT</p>
                                    <h1>{{ $product['heading'] }}<br><em>{{ $product['highlight'] }}</em></h1>
                                    <p class="home-hero-slide__description">{{ $product['description'] }}</p>
                                    <div class="home-hero-slide__actions">
                                        <a href="{{ route('category.index') }}" class="button button--primary home-hero-slide__cta">
                                            Explore the menu <span aria-hidden="true">↗</span>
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
                    <p><span data-slide-current>01</span> / <strong>{{ str_pad((string) $data['heroSlides']->count(), 2, '0', STR_PAD_LEFT) }}</strong> <i>Swipe for a little inspiration</i></p>
                    <div class="home-hero-slider__controls">
                        <div class="swiper-pagination home-hero-slider__pagination" aria-label="Choose featured dish"></div>
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous featured dish">←</button>
                        <button type="button" class="swiper-nav-button swiper-nav-button--dark" data-swiper-next aria-label="Next featured dish">→</button>
                    </div>
                </div>
            </section>
        @else
            <section class="home-empty-hero page-container">
                <p class="eyebrow">Good food, good mood</p>
                <h1>Something delicious is <em>on its way.</em></h1>
                <a href="{{ route('category.index') }}" class="button button--primary">Explore the menu <span aria-hidden="true">↗</span></a>
            </section>
        @endif

        <section class="home-promises page-container" aria-label="The Foodify difference">
            <div class="home-promise"><span aria-hidden="true">✳</span><div><strong>Made fresh</strong><small>Prepared with care</small></div></div>
            <div class="home-promise"><span aria-hidden="true">♡</span><div><strong>Made to enjoy</strong><small>Food worth slowing down for</small></div></div>
            <div class="home-promise"><span aria-hidden="true">↗</span><div><strong>Easy to order</strong><small>Your favourites in a few taps</small></div></div>
        </section>

        @if($data['offers']->isNotEmpty())
            <section class="page-container home-rail-section offers-section" aria-labelledby="offers-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">A little something extra</p>
                        <h2 id="offers-heading" class="section-title">Good deals taste <em>better.</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <p class="section-intro__aside">Use an available code at checkout and make your next meal a little sweeter.</p>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous offer">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next offer">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper offer-swiper" data-swiper="offers">
                    <div class="swiper-wrapper">
                        @foreach($data['offers'] as $offer)
                            <article class="offer-card swiper-slide">
                                <div class="offer-card__value">
                                    <strong>{{ number_format((float) $offer->value, 0) }}{{ $offer->type === 'percentage' ? '%' : '' }}</strong>
                                    <span>{{ $offer->type === 'percentage' ? 'OFF' : 'EGP OFF' }}</span>
                                </div>
                                <div class="offer-card__details">
                                    <span class="offer-card__eyebrow">{{ $offer->name }}</span>
                                    <h3>{{ $offer->description ?: 'A little saving for your next order.' }}</h3>
                                    <div class="offer-card__code-row">
                                        <code>{{ $offer->code }}</code>
                                        <button type="button" data-copy-text="{{ $offer->code }}" class="text-action">Copy code</button>
                                    </div>
                                    @if((float) $offer->minimum_order_amount > 0)
                                        <small>On orders over {{ number_format((float) $offer->minimum_order_amount, 2) }} EGP</small>
                                    @endif
                                </div>
                                <span class="offer-card__seal" aria-hidden="true">FOODIFY<br>FAVORITE</span>
                            </article>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Offer pages"></div>
            </section>
        @endif

        @if($data['sectionsWithProducts']->isNotEmpty())
            <section class="page-container home-rail-section categories-section" aria-labelledby="categories-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">Find your kind of delicious</p>
                        <h2 id="categories-heading" class="section-title">What's your <em>food mood?</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <a href="{{ route('category.index') }}" class="underlined-link">All categories <span aria-hidden="true">↗</span></a>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous category">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next category">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper category-swiper" data-swiper="categories">
                    <div class="swiper-wrapper">
                        @foreach($data['sectionsWithProducts'] as $category)
                            <a href="{{ route('category.show', $category) }}" class="category-tile swiper-slide">
                                <span class="category-tile__image"><img src="{{ $category->image_url }}" alt="" loading="lazy" decoding="async" width="420" height="320"></span>
                                <span class="category-tile__meta">
                                    <strong>{{ $category->name }}</strong>
                                    <small>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('dish', $category->products_count) }}</small>
                                </span>
                                <span class="category-tile__arrow" aria-hidden="true">↗</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Category pages"></div>
            </section>
        @endif

        @if($data['best_selling']->isNotEmpty())
            <section class="popular-section" aria-labelledby="popular-heading" data-swiper-section>
                <div class="page-container home-rail-section">
                    <div class="section-intro section-intro--split">
                        <div>
                            <p class="eyebrow">Loved by the regulars</p>
                            <h2 id="popular-heading" class="section-title">The crowd <em>favourites.</em></h2>
                        </div>
                        <div class="rail-heading-actions">
                            <a href="{{ route('category.index') }}" class="underlined-link">See the whole menu <span aria-hidden="true">↗</span></a>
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
                <img src="{{ asset('storage/images/products/image9.jpg') }}" alt="Freshly prepared pizza ready to share" loading="lazy" decoding="async">
                <span class="food-story__sticker"><strong>GOOD</strong><small>food<br>good mood</small></span>
                <span class="food-story__caption">A little more flavour in your everyday.</span>
            </div>
            <div class="food-story__copy">
                <p class="eyebrow">Not just another meal</p>
                <h2 id="food-story-heading">Bring a little <em>happiness</em> to the table.</h2>
                <p>From quick bites between plans to the meal everyone gathers around, find something that turns an ordinary moment into a better one.</p>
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
                        <p class="eyebrow">A little extra love</p>
                        <h2 id="rated-heading" class="section-title">Dishes worth <em>talking about.</em></h2>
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
                        <p class="eyebrow">Just made it to the menu</p>
                        <h2 id="latest-heading" class="section-title">Something new <em>to try.</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <span class="section-intro__aside">Fresh ideas, familiar comfort.</span>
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

        <section class="closing-note page-container" aria-label="Foodify promise">
            <span class="closing-note__ornament" aria-hidden="true">✳</span>
            <p class="eyebrow">A good meal changes the day</p>
            <h2>Come hungry.<br><em>Leave happy.</em></h2>
            <a href="{{ route('category.index') }}" class="underlined-link">Find your next favourite <span aria-hidden="true">↗</span></a>
        </section>
    </div>
@endsection
