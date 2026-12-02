<a href="#main-content" class="skip-link">Skip to content</a>
<header class="site-header">
    <div class="page-container site-header__inner">
        <a href="{{ route('home.index') }}" class="brand" aria-label="Foodify home">
            <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="42" height="42">
            <span>foodify<span class="brand__dot">.</span></span>
        </a>

        <nav class="desktop-nav" aria-label="Main navigation">
            <a href="{{ route('home.index') }}" @class(['is-active' => request()->routeIs('home.index')])>Home</a>
            <a href="{{ route('category.index') }}" @class(['is-active' => request()->routeIs('category.*')])>Menu</a>
            @auth
                <a href="{{ route('profile.showOrders') }}" @class(['is-active' => request()->routeIs('profile.showOrders')])>My orders</a>
                <a href="{{ route('favorite.showFavorite') }}" @class(['is-active' => request()->routeIs('favorite.showFavorite')])>Saved dishes</a>
            @endauth
        </nav>

        <div class="header-actions">
            @auth
                <a href="{{ route('get-cart.index') }}" class="header-cart" aria-label="Cart, {{ $cartCount }} items">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="9.5" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                    <span class="header-cart__label">Bag</span>
                    <span class="cart-count" data-cart-count>{{ $cartCount }}</span>
                </a>
                <a href="{{ route('profile.profilePage') }}" class="header-account" aria-label="My account">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                </a>
            @else
                <a href="{{ route('login.show') }}" class="header-login">Log in</a>
                <a href="{{ route('register.show') }}" class="button button--small">Join us</a>
            @endauth
            <button type="button" class="mobile-menu-toggle" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span></span><span></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="mobile-menu" data-mobile-menu hidden aria-label="Mobile navigation">
        <a href="{{ route('home.index') }}">Home</a>
        <a href="{{ route('category.index') }}">Explore the menu</a>
        @auth
            <a href="{{ route('profile.showOrders') }}">My orders</a>
            <a href="{{ route('favorite.showFavorite') }}">Saved dishes</a>
            <a href="{{ route('profile.profilePage') }}">My account</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Sign out</button></form>
        @else
            <a href="{{ route('login.show') }}">Log in</a>
            <a href="{{ route('register.show') }}">Create an account</a>
        @endauth
    </nav>
</header>
