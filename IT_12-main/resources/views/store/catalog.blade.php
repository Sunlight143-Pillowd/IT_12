@php
    $currentFilter = $filter ?? 'all';
    $filterRoute = match ($type) {
        'desktop' => 'store.desktops',
        'laptop' => 'store.laptops',
        'accessory' => 'store.accessories',
        'category' => 'store.category',
        default => 'store.special-offers',
    };
@endphp

<x-app-layout>
    <x-slot name="title">{{ $title }} | Computer Boss Davao</x-slot>

    <div class="store-container store-collection">
        <nav class="store-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Store</a>
            <x-store.icon name="arrow-right" />
            @if ($type === 'category')
                <a href="{{ route('store.categories') }}">Categories</a>
                <x-store.icon name="arrow-right" />
            @endif
            <span aria-current="page">{{ $title }}</span>
        </nav>

        <header class="store-collection-heading">
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </header>

        @if (session('status'))
            <p class="store-notice store-notice-success" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->has('quantity') || $errors->has('image'))
            <p class="store-notice store-notice-error" role="alert">{{ $errors->first('quantity') ?: $errors->first('image') }}</p>
        @endif

        @if (count($filters) > 1)
            <nav aria-label="Filter products" class="store-filters">
                @foreach ($filters as $value => $label)
                    @php
                        $routeParameters = $type === 'category'
                            ? ['categorySlug' => $categorySlug]
                            : ($value === 'all' ? [] : ['filter' => $value]);
                    @endphp
                    <a href="{{ route($filterRoute, $routeParameters) }}"
                       @if ($currentFilter === $value) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        <div class="store-results-header">
            <p>{{ $products->count() }} {{ Str::plural('product', $products->count()) }}</p>
            <p>Displayed prices include 12% Philippine VAT.</p>
        </div>

        <div class="store-product-grid">
            @forelse ($products as $product)
                @php($availableStock = $product->availableStock())
                <article class="store-product-card" x-data="{ preview: null }">
                    <div class="store-product-media">
                        @if ($product->image_path)
                            <button type="button" class="store-image-view-trigger store-product-image-trigger"
                                    aria-label="View larger photo of {{ $product->name }}"
                                    @click="$dispatch('store-product-image-open', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                            </button>
                        @else
                            <template x-if="preview">
                                <button type="button" class="store-image-view-trigger store-product-image-trigger"
                                        aria-label="View larger photo of {{ $product->name }}"
                                        @click="$dispatch('store-product-image-open', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                                    <img :src="preview" alt="{{ $product->name }}">
                                </button>
                            </template>
                            <div class="store-image-fallback" x-show="!preview">
                                <x-store.icon name="box" />
                                <span>Photo unavailable</span>
                            </div>
                            @if (Auth::user()?->hasPermission('inventory.manage'))
                                <form method="POST" action="{{ route('inventory.products.image', $product) }}" enctype="multipart/form-data" class="store-category-upload">
                                    @csrf
                                    <label>
                                        <span>Upload Photo</span>
                                        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp" required class="sr-only"
                                               @change="if (preview) URL.revokeObjectURL(preview); preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                                    </label>
                                    <button type="submit" x-show="preview" x-cloak>Save Photo</button>
                                </form>
                            @endif
                        @endif
                    </div>
                    <div class="store-product-body">
                        <h2>{{ $product->name }}</h2>
                        @if (filled($product->description))
                            <p>{{ $product->description }}</p>
                        @endif
                        <div class="store-product-meta">
                            <strong>₱{{ number_format($product->price, 0) }}</strong>
                            <span @class(['store-stock', 'store-stock-low' => $availableStock <= $product->low_stock_threshold])>{{ $availableStock }} in stock</span>
                        </div>
                        <x-store.cart-controls :product="$product" :available-stock="$availableStock" />
                    </div>
                </article>
            @empty
                <div class="store-empty">
                    <x-store.icon name="box" />
                    <h2>No stock available.</h2>
                    <p>Choose another category to see what’s in stock.</p>
                    <a href="{{ route('store.categories') }}" class="store-text-link">Browse categories <x-store.icon name="arrow-right" /></a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
