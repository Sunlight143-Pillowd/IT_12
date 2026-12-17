<x-app-layout>
    <x-slot name="title">{{ $product->name }} | Computer Boss Davao</x-slot>

    <div class="store-container store-collection">
        <nav class="store-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Store</a>
            <x-store.icon name="arrow-right" />
            <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <article class="store-product-detail">
            <div class="store-product-detail-media">
                @if ($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                @else
                    <div class="store-image-fallback">
                        <x-store.icon name="box" />
                        <span>Photo unavailable</span>
                    </div>
                @endif
            </div>

            <div class="store-product-detail-content">
                <p class="store-eyebrow">Product details</p>
                <h1>{{ $product->name }}</h1>

                <section aria-labelledby="product-description-title">
                    <h2 id="product-description-title" class="font-semibold">Product description</h2>
                    <p class="store-product-detail-description">
                        {{ filled($product->description) ? $product->description : 'No additional product details are available.' }}
                    </p>
                </section>

                <div class="store-product-meta">
                    <strong>₱{{ number_format($product->price, 0) }}</strong>
                    @if ($availableStock > 0)
                        <span class="store-stock">{{ $availableStock }} in stock</span>
                    @else
                        <span class="store-stock store-stock-low">Out of stock</span>
                    @endif
                </div>

                <section class="store-product-specs" aria-labelledby="product-specifications-title">
                    <h2 id="product-specifications-title">Specifications</h2>
                    <dl>
                        @if (filled($product->sku))
                            <div>
                                <dt>SKU</dt>
                                <dd>{{ $product->sku }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt>Product type</dt>
                            <dd>{{ ucwords(str_replace(['-', '_'], ' ', $product->type)) }}</dd>
                        </div>
                        @if (filled($product->category))
                            <div>
                                <dt>Category</dt>
                                <dd>{{ $product->category }}</dd>
                            </div>
                        @endif
                        @if (filled($product->size))
                            <div>
                                <dt>Size</dt>
                                <dd>{{ $product->size }}</dd>
                            </div>
                        @endif
                        @if (filled($product->tags))
                            <div>
                                <dt>Tags</dt>
                                <dd>{{ $product->tags }}</dd>
                            </div>
                        @endif
                        @if ($product->warranty_months !== null)
                            <div>
                                <dt>Warranty</dt>
                                <dd>{{ $product->warranty_months }} months</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <x-store.cart-controls :product="$product" :available-stock="$availableStock" />
                <a href="{{ route('home') }}" class="store-text-link">Continue browsing <x-store.icon name="arrow-right" /></a>
            </div>
        </article>
    </div>
</x-app-layout>
