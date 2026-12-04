<x-app-layout>
    <x-slot name="title">Your Cart | Computer Boss Davao</x-slot>

    @php
        /** @var \Illuminate\Support\ViewErrorBag $errors */
        $cartVat = \App\Support\PhilippineVat::breakdown((float) $subtotal);
    @endphp

    <x-slot name="header">
        <div>
            <h1 class="store-page-title">{{ __('Your Cart') }}</h1>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (count($items) === 0)
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                    <h3 class="text-xl font-bold text-gray-900">Your cart is empty</h3>
                    <p class="mt-2 text-sm text-gray-500">Browse the shop and add products to get started.</p>
                    <a href="{{ route('store.categories') }}" class="store-button store-button-dark mt-5">
                        Browse products
                    </a>
                </div>
            @else
                <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
                    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-5 py-4">
                            <h3 class="font-bold text-gray-900">Order items</h3>
                        </div>
                        <div class="divide-y divide-gray-100 px-5">
                            @foreach ($items as $item)
                                <article class="flex flex-col gap-4 py-5 sm:flex-row sm:items-center">
                                    @if ($item['product']->image_path)
                                        <button type="button" class="store-image-view-trigger store-cart-image-trigger"
                                                aria-label="View larger photo of {{ $item['product']->name }}"
                                                @click="$dispatch('store-product-image-open', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                                            <img src="{{ asset('storage/'.$item['product']->image_path) }}" alt="{{ $item['product']->name }}" class="h-full w-full rounded-xl bg-gray-100 object-cover">
                                        </button>
                                    @else
                                        <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-3xl font-light text-green-500" aria-label="No product photo available">＋</div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-bold text-gray-900">{{ $item['product']->name }}</h4>
                                        <p class="mt-1 text-sm text-gray-500">₱{{ number_format($item['product']->price, 2) }} each</p>
                                        <p class="mt-1 text-xs text-gray-500">{{ $item['available_stock'] }} available</p>
                                        @if (! $item['product']->is_active || $item['available_stock'] < 1)
                                            <p class="mt-1 text-sm text-red-600">Currently unavailable. Remove this item to continue.</p>
                                        @elseif ($item['quantity'] > $item['available_stock'])
                                            <p class="mt-1 text-sm text-amber-700">Only {{ $item['available_stock'] }} available; this cart item cannot be ordered.</p>
                                        @endif
                                    </div>
                                    <form x-data="{ quantity: {{ $item['quantity'] }}, available: {{ $item['available_stock'] }} }" x-ref="quantityForm" method="POST" action="{{ route('cart.items.update', $item['product']) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantity" x-model="quantity">
                                        <button type="button"
                                                aria-label="Decrease quantity of {{ $item['product']->name }}"
                                                @click="quantity = Math.max(1, Math.min(available, quantity - 1)); $nextTick(() => $refs.quantityForm.requestSubmit())"
                                                :disabled="quantity <= 1 || available < 1"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-300 text-lg font-semibold text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">−</button>
                                        <span x-text="quantity" aria-live="polite" class="min-w-6 text-center text-sm font-semibold text-gray-900">{{ $item['quantity'] }}</span>
                                        <button type="button"
                                                aria-label="Increase quantity of {{ $item['product']->name }}"
                                                @click="quantity = Math.min(available, quantity + 1); $nextTick(() => $refs.quantityForm.requestSubmit())"
                                                :disabled="quantity >= available"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-300 text-lg font-semibold text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">+</button>
                                    </form>
                                    <div class="sm:text-right">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Subtotal</p>
                                        <p class="mt-1 font-black text-gray-900">₱{{ number_format($item['line_total'], 2) }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('cart.items.destroy', $item['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Remove {{ $item['product']->name }} from cart" class="rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                            Remove
                                        </button>
                                    </form>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <aside class="h-fit rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-black uppercase tracking-wide text-gray-900">Cart Totals</h3>
                        <div class="mt-5 space-y-3 border-b border-gray-100 pb-4 text-sm">
                            <p class="text-xs text-gray-500">Catalog prices include 12% Philippine VAT.</p>
                            <div class="flex justify-between gap-4 text-gray-600">
                                <span>Amount before VAT</span>
                                <span class="font-semibold text-gray-900">₱{{ number_format($cartVat['net'], 2) }}</span>
                            </div>
                            <div class="flex justify-between gap-4 text-gray-600">
                                <span>VAT (12%, included)</span>
                                <span class="font-semibold text-gray-900">₱{{ number_format($cartVat['vat'], 2) }}</span>
                            </div>
                            <div class="flex justify-between gap-4 border-t border-gray-100 pt-3 font-bold text-gray-900">
                                <span>Total (VAT included)</span>
                                <span>₱{{ number_format($cartVat['total'], 2) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="store-button store-button-dark mt-5 w-full">
                            Proceed to checkout
                        </a>
                        <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">Review your shipping and billing details before placing the order.</p>
                    </aside>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
