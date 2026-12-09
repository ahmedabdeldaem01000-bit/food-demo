<a href="#main-content" class="skip-link">{{ __('ui.common.skip') }}</a>
<header class="site-header" data-site-header>
    <div class="page-container site-header__inner">
        <a href="{{ route('home.index') }}" class="brand" aria-label="Foodify {{ __('ui.common.home') }}">
            <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="42" height="42">
            <span>foodify<span class="brand__dot">.</span></span>
        </a>

        <nav class="desktop-nav" aria-label="{{ __('ui.common.menu') }}">
            <a href="{{ route('home.index') }}" @class(['is-active' => request()->routeIs('home.index')])>{{ __('ui.common.home') }}</a>
            <a href="{{ route('category.index') }}" @class(['is-active' => request()->routeIs('category.*')])>{{ __('ui.common.menu') }}</a>
            @auth
                <a href="{{ route('profile.showOrders') }}">{{ __('ui.common.orders') }}</a>
                <a href="{{ route('favorite.showFavorite') }}">{{ __('ui.common.saved') }}</a>
            @endauth
        </nav>

        <div class="header-actions">
            <button type="button" class="theme-toggle theme-toggle--header" data-theme-toggle
                data-light-label="{{ __('ui.common.theme_light') }}"
                data-dark-label="{{ __('ui.common.theme_dark') }}"
                aria-label="{{ __('ui.common.theme_dark') }}" title="{{ __('ui.common.theme_dark') }}">
                <svg data-theme-icon="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                <svg data-theme-icon="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.7 8.7 0 1 0 20.2 15.3Z"/></svg>
            </button>
            <form action="{{ route('locale.update') }}" method="POST" class="desktop-language-switch" aria-label="{{ __('ui.common.language') }}">
                @csrf
                <button type="submit" name="locale" value="en" @class(['is-active' => app()->isLocale('en')]) aria-label="English" @if(app()->isLocale('en')) aria-current="true" @endif>EN</button>
                <button type="submit" name="locale" value="ar" @class(['is-active' => app()->isLocale('ar')]) aria-label="العربية" @if(app()->isLocale('ar')) aria-current="true" @endif>ع</button>
            </form>
            @auth
                <a href="{{ route('get-cart.index') }}" class="header-cart" aria-label="{{ __('ui.common.bag') }}, {{ $cartCount }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="9.5" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                    <span class="header-cart__label">{{ __('ui.common.bag') }}</span>
                    <span class="cart-count" data-cart-count>{{ $cartCount }}</span>
                </a>
                <a href="{{ route('profile.profilePage') }}" class="header-account" aria-label="{{ __('ui.common.account') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                </a>
            @else
                <a href="{{ route('login.show') }}" class="header-login">{{ __('ui.common.login') }}</a>
                <a href="{{ route('register.show') }}" class="button button--small">{{ __('ui.common.join') }}</a>
            @endauth
            <button type="button" class="mobile-menu-toggle" data-menu-toggle
                data-open-label="{{ __('ui.common.open_menu') }}"
                data-close-label="{{ __('ui.common.close_menu') }}"
                aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('ui.common.open_menu') }}">
                <span></span><span></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="mobile-menu" data-mobile-menu hidden tabindex="-1" aria-label="{{ __('ui.common.menu') }}">
        <div class="mobile-menu__links">
            <a href="{{ route('home.index') }}" data-menu-link>{{ __('ui.common.home') }}</a>
            <a href="{{ route('category.index') }}" data-menu-link>{{ __('ui.common.explore_menu') }}</a>
            @auth
                <a href="{{ route('profile.showOrders') }}" data-menu-link>{{ __('ui.common.orders') }}</a>
                <a href="{{ route('favorite.showFavorite') }}" data-menu-link>{{ __('ui.common.saved') }}</a>
                <a href="{{ route('notification.index') }}" class="mobile-menu__notification" data-menu-link
                   aria-label="{{ __('ui.common.notifications') }}{{ $unreadNotificationCount > 0 ? ', ' . trans_choice('ui.common.unread', $unreadNotificationCount, ['count' => $unreadNotificationCount]) : '' }}">
                    <span class="mobile-menu__notification-label">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                        <span>{{ __('ui.common.notifications') }}</span>
                    </span>
                    @if($unreadNotificationCount > 0)
                        <span class="mobile-menu__badge">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.profilePage') }}" data-menu-link>{{ __('ui.common.account') }}</a>
                <form action="{{ route('logout') }}" method="POST" class="mobile-menu__logout">@csrf
                    <button type="submit">{{ __('ui.common.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login.show') }}" data-menu-link>{{ __('ui.common.login') }}</a>
                <a href="{{ route('register.show') }}" data-menu-link>{{ __('ui.auth.create_account') }}</a>
            @endauth
        </div>
        <div class="mobile-menu__preferences">
            <span class="mobile-menu__language-label">{{ __('ui.common.theme') }}</span>
            <button type="button" class="theme-toggle theme-toggle--menu" data-theme-toggle
                data-light-label="{{ __('ui.common.theme_light') }}"
                data-dark-label="{{ __('ui.common.theme_dark') }}"
                aria-label="{{ __('ui.common.theme_dark') }}">
                <span class="theme-toggle__icons" aria-hidden="true">
                    <svg data-theme-icon="sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg data-theme-icon="moon" viewBox="0 0 24 24"><path d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.7 8.7 0 1 0 20.2 15.3Z"/></svg>
                </span>
                <span data-theme-toggle-label>{{ __('ui.common.theme_dark') }}</span>
            </button>
        </div>
        <div class="mobile-menu__language">
            <span class="mobile-menu__language-label">{{ __('ui.common.language') }}</span>
            <form action="{{ route('locale.update') }}" method="POST" class="language-switcher">@csrf
                <button type="submit" name="locale" value="en" @class(['is-active' => app()->isLocale('en')]) @if(app()->isLocale('en')) aria-current="true" @endif>{{ __('ui.common.english') }}</button>
                <button type="submit" name="locale" value="ar" @class(['is-active' => app()->isLocale('ar')]) @if(app()->isLocale('ar')) aria-current="true" @endif>{{ __('ui.common.arabic') }}</button>
            </form>
        </div>
    </nav>
</header>
