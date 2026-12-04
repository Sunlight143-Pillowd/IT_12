<x-app-layout>
    <x-slot name="title">Categories | Computer Boss Davao</x-slot>

    <div class="store-container store-collection">
        <nav class="store-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Store</a>
            <x-store.icon name="arrow-right" />
            <span aria-current="page">Categories</span>
        </nav>

        <header class="store-collection-heading">
            <h1>Shop by category</h1>
            <p>Browse in-stock computers, components, and accessories.</p>
        </header>

        @if (session('status'))
            <p class="store-notice store-notice-success" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->has('image'))
            <p class="store-notice store-notice-error" role="alert">{{ $errors->first('image') }}</p>
        @endif

        <div class="store-category-grid">
            @forelse ($categories as $category)
                <x-store.category-card :category="$category" />
            @empty
                <p class="store-empty">No categories have products in stock right now.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
