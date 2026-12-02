<footer class="site-footer">
    <div class="page-container site-footer__top">
        <div class="footer-brand-block">
            <a href="{{ route('home.index') }}" class="brand brand--footer">
                <img src="{{ asset('images/foodify-mark.svg') }}" alt="" width="38" height="38">
                <span>foodify<span class="brand__dot">.</span></span>
            </a>
            <p>Good ingredients. Thoughtful cooking. Food worth slowing down for.</p>
        </div>
        <div class="footer-links">
            <div>
                <span class="footer-links__heading">Discover</span>
                <a href="{{ route('home.index') }}">Home</a>
                <a href="{{ route('category.index') }}">Our menu</a>
            </div>
            <div>
                <span class="footer-links__heading">Your account</span>
                @auth
                    <a href="{{ route('profile.showOrders') }}">Orders</a>
                    <a href="{{ route('favorite.showFavorite') }}">Saved dishes</a>
                @else
                    <a href="{{ route('login.show') }}">Log in</a>
                    <a href="{{ route('register.show') }}">Create account</a>
                @endauth
            </div>
        </div>
    </div>
    <div class="page-container site-footer__bottom">
        <span>© {{ date('Y') }} Foodify</span>
        <span>Made for the love of good food.</span>
    </div>
</footer>
@livewireScripts
@stack('script')
</body>
</html>
