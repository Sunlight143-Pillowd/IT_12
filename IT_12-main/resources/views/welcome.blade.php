<x-app-layout>
    <x-slot name="title">Computer Boss Davao | Custom PCs &amp; Hardware</x-slot>

    <div class="store-container home-page">
        @if (session('status'))
            <p class="store-notice store-notice-success" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->has('quantity') || $errors->has('image'))
            <p class="store-notice store-notice-error" role="alert">{{ $errors->first('quantity') ?: $errors->first('image') }}</p>
        @endif

        <section class="home-hero" aria-labelledby="hero-title">
            <img src="{{ asset('images/pc-build-hero.jpg') }}" class="home-hero-image" width="1536" height="1024" alt="" fetchpriority="high">
            <div class="home-hero-copy">
                <p class="store-eyebrow home-hero-kicker"><span aria-hidden="true"></span> Custom PCs &amp; hardware</p>
                <h1 id="hero-title">Build your<br> <em>next rig.</em></h1>
                <p class="home-hero-description">Shop gaming desktops, laptops, and PC parts, or pick the components for a custom build.</p>
                <div class="home-hero-actions">
                    <a href="{{ route('buildpc.customer') }}" class="store-button store-button-lime">Build a PC <x-store.icon name="arrow-right" /></a>
                    <a href="{{ route('store.desktops') }}" class="store-button store-button-outline">Shop desktops</a>
                </div>
            </div>
        </section>

        <section class="home-section" aria-labelledby="shop-category-title">
            <div class="store-section-heading">
                <h2 id="shop-category-title">Shop by category</h2>
                <a href="{{ route('store.categories') }}" class="store-text-link">All categories <x-store.icon name="arrow-right" /></a>
            </div>

            <div class="home-departments">
                <a href="{{ route('store.desktops') }}" class="home-department">
                    <img src="{{ asset('images/shop-desktops.jpg') }}" width="480" height="320" alt="" loading="lazy">
                    <span>Desktops <x-store.icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('store.laptops') }}" class="home-department">
                    <img src="{{ asset('images/shop-laptops.jpg') }}" width="480" height="320" alt="" loading="lazy">
                    <span>Laptops <x-store.icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('store.accessories', ['filter' => 'components']) }}" class="home-department">
                    <img src="{{ asset('images/shop-components.jpg') }}" width="480" height="320" alt="" loading="lazy">
                    <span>PC components <x-store.icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('store.accessories') }}" class="home-department">
                    <img src="{{ asset('images/shop-accessories.jpg') }}" width="480" height="320" alt="" loading="lazy">
                    <span>Accessories <x-store.icon name="arrow-right" /></span>
                </a>
            </div>
        </section>

        <section class="home-section" aria-labelledby="special-offers-title">
            <div class="store-section-heading">
                <h2 id="special-offers-title">Special offers</h2>
                <a href="{{ route('store.special-offers') }}" class="store-text-link">All offers <x-store.icon name="arrow-right" /></a>
            </div>

            <div class="home-offers"
                 data-product-carousel
                 x-data="{ activeSlide: 0, slides: @js($carouselSlides), move(offset) { this.activeSlide = (this.activeSlide + offset + this.slides.length) % this.slides.length; } }"
                 role="region"
                 aria-roledescription="carousel"
                 aria-label="Product carousel"
                 @if ($specialOffers->count() > 1)
                     tabindex="0" @keydown.left.prevent="move(-1)" @keydown.right.prevent="move(1)"
                 @endif>
                @forelse ($specialOffers as $index => $product)
                    @php($availableStock = $product->availableStock())
                    <article class="home-offer-slide" x-show="activeSlide === {{ $index }}" @if ($index > 0) x-cloak @endif
                             role="group" aria-roledescription="slide" aria-label="{{ $index + 1 }} of {{ $specialOffers->count() }}">
                        <div class="home-offer-media">
                            @if ($product->featured_image_path)
                                <button type="button" class="store-image-view-trigger store-home-image-trigger"
                                        aria-label="View larger photo of {{ $product->name }}"
                                        @click="$dispatch('store-product-image-open', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                                    <img src="{{ asset('storage/'.$product->featured_image_path) }}" alt="{{ $product->name }}" loading="lazy">
                                </button>
                            @else
                                <div class="store-image-fallback">
                                    <x-store.icon name="box" />
                                    <span>Product image coming soon</span>
                                </div>
                            @endif
                        </div>
                        <div class="home-offer-info">
                            <p class="store-eyebrow">Special offer</p>
                            <h3>{{ $product->name }}</h3>
                            <p class="home-offer-description">{{ $carouselSlides[$index]['description'] }}</p>
                            <p class="home-offer-price">₱{{ number_format($product->price, 0) }}</p>
                            <p class="home-offer-stock">{{ $availableStock }} in stock <span aria-hidden="true">·</span> 12% Philippine VAT included</p>
                        </div>
                    </article>
                @empty
                    <p class="store-empty">There are no special offers right now.</p>
                @endforelse

                @if ($specialOffers->count() > 1)
                    <div class="home-offer-controls" x-cloak>
                        <button type="button" @click="move(-1)" aria-label="Previous special offer" class="store-icon-button"><x-store.icon name="arrow-left" /></button>
                        <div class="home-offer-dots" role="group" aria-label="Choose a special offer">
                            @foreach ($specialOffers as $index => $product)
                                <button type="button" @click="activeSlide = {{ $index }}"
                                        :aria-current="activeSlide === {{ $index }} ? 'true' : 'false'"
                                        aria-label="Show {{ $product->name }}"></button>
                            @endforeach
                        </div>
                        <button type="button" @click="move(1)" aria-label="Next special offer" class="store-icon-button"><x-store.icon name="arrow-right" /></button>
                        <span class="sr-only" aria-live="polite" x-text="slides[activeSlide]?.name"></span>
                    </div>
                @endif
            </div>
        </section>

        @if ($categoryCards !== [])
            <section class="home-section" aria-labelledby="inventory-category-title">
                <div class="store-section-heading">
                    <h2 id="inventory-category-title">In-stock categories</h2>
                </div>
                <div class="store-category-grid">
                    @foreach ($categoryCards as $category)
                        <x-store.category-card :category="$category" :allow-upload="Auth::user()?->hasPermission('inventory.manage')" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
