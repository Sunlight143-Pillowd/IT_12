<footer class="store-footer">
    <div class="store-container">
        <div class="store-footer-main">
            <div class="store-footer-brand">
                <a href="{{ route('home') }}" aria-label="Computer Boss Davao home"><x-application-logo /></a>
            </div>

            <div>
                <h2>Shop</h2>
                <a href="{{ route('store.desktops') }}">Desktops</a>
                <a href="{{ route('store.laptops') }}">Laptops</a>
                <a href="{{ route('store.categories') }}">Categories</a>
                <a href="{{ route('buildpc.customer') }}">Build a PC</a>
            </div>

            <div>
                <h2>Get in touch</h2>
                <a href="tel:{{ config('store.phone') }}">{{ config('store.phone') }}</a>
                <a href="mailto:admin@davaobosscomputer.com">admin@davaobosscomputer.com</a>
                <a href="https://www.facebook.com/computerboss.ph" target="_blank" rel="noopener noreferrer">Computer Boss Davao on Facebook</a>
            </div>

            <div>
                <h2>Visit the store</h2>
                <address>{{ config('store.address') }}</address>
                <a href="https://maps.google.com/?q={{ urlencode(config('store.address')) }}" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
            </div>
        </div>

        <p class="store-footer-copyright">© {{ date('Y') }} {{ config('store.name') }}</p>
    </div>
</footer>
