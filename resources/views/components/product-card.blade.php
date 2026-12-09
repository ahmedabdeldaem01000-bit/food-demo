@php($isFavorite = (bool) ($product->is_favorite ?? request()->routeIs('favorite.showFavorite')))
<article class="food-card">
    <a href="{{ route('product.show', $product) }}" class="food-card__media" tabindex="0">
        <img
            src="{{ $product->image_url }}"
            srcset="{{ $product->image_srcset }}"
            sizes="(max-width: 640px) 88vw, (max-width: 1024px) 42vw, 320px"
            alt="{{ $product->display_name }}"
            loading="lazy"
            decoding="async"
            width="640"
            height="480"
        >
        @if($badge)
            <span class="food-card__badge">{{ $badge }}</span>
        @elseif($product->category)
            <span class="food-card__badge food-card__badge--soft">{{ $product->category->display_name }}</span>
        @endif
        <span class="food-card__view" aria-hidden="true">{{ __('ui.home.view_dish') }} <span>↗</span></span>
    </a>
    <div class="food-card__body">
        <div class="food-card__title-row">
            <a href="{{ route('product.show', $product) }}" class="food-card__title">{{ $product->display_name }}</a>
            <span class="food-card__price">{{ number_format((float) $product->price, 2) }} <small>EGP</small></span>
        </div>
        @if($product->display_description)
            <p class="food-card__description">{{ $product->display_description }}</p>
        @else
            <p class="food-card__description">{{ __('ui.home.prepared_fallback') }}</p>
        @endif
        <div class="food-card__actions">
            @auth
                <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" data-async-form="favorite">
                    @csrf
                    <button
                        type="submit"
                        class="favorite-button {{ $isFavorite ? 'is-active' : '' }}"
                        data-favorite-button
                        data-favorite-state="{{ $isFavorite ? 'active' : 'inactive' }}"
                        aria-label="{{ $isFavorite ? __('ui.home.remove_saved') : __('ui.home.save_dish') }}"
                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    >{{ $isFavorite ? '♥' : '♡' }}</button>
                </form>
                <form action="{{ route('cart.add', $product->id) }}" method="POST" data-async-form="cart" class="food-card__add-form">
                    @csrf
                    <button type="submit" class="button button--add">{{ __('ui.home.add_to_bag') }} <span aria-hidden="true">+</span></button>
                </form>
            @else
                <a href="{{ route('login.show') }}" class="favorite-button" aria-label="{{ __('ui.home.login_to_save') }}">♡</a>
                <a href="{{ route('login.show') }}" class="button button--add">{{ __('ui.home.login_to_order') }} <span aria-hidden="true">↗</span></a>
            @endauth
        </div>
    </div>
</article>
