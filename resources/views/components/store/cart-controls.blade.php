@props(['product', 'availableStock'])

@php
    $cartQuantity = (int) (session('cart', [])[$product->id] ?? 0);
@endphp

<div class="store-cart-controls">
    @if ($availableStock > 0)
        @auth
            <form method="POST" action="{{ route('cart.items.store', $product) }}">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit"
                        aria-label="Add {{ $product->name }} to cart"
                        title="Add to cart"
                        @disabled($cartQuantity >= $availableStock)
                        class="store-button store-button-dark">
                    <x-store.icon name="cart" />
                    <span>Add to cart</span>
                </button>
            </form>
        @else
            <button type="button"
                    x-data=""
                    x-on:click="$dispatch('open-modal', 'sign-in-required')"
                    aria-haspopup="dialog"
                    aria-label="Add {{ $product->name }} to cart"
                    title="Add to cart"
                    @disabled($cartQuantity >= $availableStock)
                    class="store-button store-button-dark">
                <x-store.icon name="cart" />
                <span>Add to cart</span>
            </button>
        @endauth
    @else
        <button type="button" disabled class="store-button store-button-dark">
            Out of stock
        </button>
    @endif

</div>
