@php($isFavorite = (bool) ($product->is_favorite ?? request()->routeIs('favorite.showFavorite')))
<article class="food-card">
    <a href="{{ route('product.show', $product) }}" class="food-card__media" tabindex="0">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="640" height="480">
        @if($badge)
            <span class="food-card__badge">{{ $badge }}</span>
        @elseif($product->category)
            <span class="food-card__badge food-card__badge--soft">{{ $product->category->name }}</span>
        @endif
        <span class="food-card__view" aria-hidden="true">View dish <span>↗</span></span>
    </a>
    <div class="food-card__body">
        <div class="food-card__title-row">
            <a href="{{ route('product.show', $product) }}" class="food-card__title">{{ $product->name }}</a>
            <span class="food-card__price">{{ number_format((float) $product->price, 2) }} <small>EGP</small></span>
        </div>
        @if($product->description)
            <p class="food-card__description">{{ $product->description }}</p>
        @else
            <p class="food-card__description">Prepared fresh and served just the way you like it.</p>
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
                        aria-label="{{ $isFavorite ? 'Remove from saved dishes' : 'Save this dish' }}"
                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    >{{ $isFavorite ? '♥' : '♡' }}</button>
                </form>
                <form action="{{ route('cart.add', $product->id) }}" method="POST" data-async-form="cart" class="food-card__add-form">
                    @csrf
                    <button type="submit" class="button button--add text-">Add to bag <span aria-hidden="true">+</span></button>
                </form>
            @else
                <a href="{{ route('login.show') }}" class="favorite-button" aria-label="Log in to save this dish">♡</a>
                <a href="{{ route('login.show') }}" class="button button--add">Log in to order <span aria-hidden="true">↗</span></a>
            @endauth
        </div>
    </div>
</article>
