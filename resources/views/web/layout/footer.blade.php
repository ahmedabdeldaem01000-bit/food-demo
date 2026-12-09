<footer class="site-footer">
    <div class="page-container site-footer__top">
        <div class="footer-brand-block">
            <a href="{{ route('home.index') }}" class="brand brand--footer">
                <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="38" height="38">
                <span>foodify<span class="brand__dot">.</span></span>
            </a>
            <p>{{ __('ui.footer.tagline') }}</p>
        </div>
        <div class="footer-links">
            <div>
                <span class="footer-links__heading">{{ __('ui.footer.discover') }}</span>
                <a href="{{ route('home.index') }}">{{ __('ui.common.home') }}</a>
                <a href="{{ route('category.index') }}">{{ __('ui.common.menu') }}</a>
            </div>
            <div>
                <span class="footer-links__heading">{{ __('ui.footer.account') }}</span>
                @auth
                    <a href="{{ route('profile.showOrders') }}">{{ __('ui.common.orders') }}</a>
                    <a href="{{ route('favorite.showFavorite') }}">{{ __('ui.common.saved') }}</a>
                @else
                    <a href="{{ route('login.show') }}">{{ __('ui.common.login') }}</a>
                    <a href="{{ route('register.show') }}">{{ __('ui.auth.create_account') }}</a>
                @endauth
            </div>
        </div>
    </div>
    <div class="page-container site-footer__bottom">
        <span>© {{ date('Y') }} Foodify</span>
        <span>{{ __('ui.footer.made_love') }}</span>
    </div>
</footer>
@livewireScripts
@stack('script')
</body>
</html>
