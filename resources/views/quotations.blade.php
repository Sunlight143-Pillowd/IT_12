<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Quotations') }}</h2>
            <a href="{{ route('dashboard') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Dashboard</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-4 text-xl font-bold text-gray-900">Build a Quotation</h3>

                    <div class="mb-4">
                        <label for="quote-category-filter" class="mb-1 block text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500">Filter by category</label>
                        <select id="quote-category-filter" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                            <option value="all">All Categories</option>
                            @foreach ($products->pluck('category')->filter()->unique()->sort()->values() as $category)
                                <option value="{{ strtolower($category) }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <input id="quote-product-search" type="text" placeholder="Search products…" class="mb-4 w-full rounded border border-gray-300 px-3 py-2 text-sm">

                    <div id="quote-product-grid" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <button type="button"
                                    class="quote-product-btn rounded border border-gray-200 bg-gray-50 p-3 text-left transition hover:border-green-600 hover:bg-green-50"
                                    data-search="{{ strtolower($product->name . ' ' . $product->category) }}"
                                    data-category="{{ strtolower($product->category) }}"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}">
                                <p class="text-sm font-bold text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $product->category }}</p>
                                <p class="mt-2 text-sm font-bold text-green-600">₱{{ number_format($product->price, 2) }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-4 text-xl font-bold text-gray-900">Quotation Details</h3>
                    <form method="POST" action="{{ route('quotation.store') }}" id="quote-form">
                        @csrf
                        <input type="hidden" name="cart_json" id="quote-cart-json">
                        <input type="text" name="customer_name" placeholder="Customer name" required class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <input type="text" name="customer_address" placeholder="Address" maxlength="255" value="{{ old('customer_address') }}" class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <input type="text" name="customer_contact" placeholder="Phone or email" class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <textarea name="notes" rows="3" placeholder="Notes (optional)" class="mb-4 w-full rounded border border-gray-300 px-3 py-2 text-sm"></textarea>

                        <div id="quote-cart-items" class="mb-4 min-h-30 space-y-2 text-sm">
                            <p id="quote-cart-empty-msg" class="text-gray-400">No items yet.</p>
                        </div>

                        <div class="flex items-center justify-between border-t border-gray-200 pt-3 text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span id="quote-cart-total">₱0.00</span>
                        </div>
                        <div class="mt-2 space-y-2 border-t border-gray-100 pt-3 text-sm">
                            <div class="flex justify-between gap-4 text-gray-600"><span>Amount before VAT</span><span id="quote-cart-net">₱0.00</span></div>
                            <div class="flex justify-between gap-4 text-gray-600"><span>VAT (12%, included)</span><span id="quote-cart-vat">₱0.00</span></div>
                            <p class="text-xs text-gray-500">Catalog prices include Philippine VAT. Final quotation total includes VAT.</p>
                        </div>

                        <button type="submit" id="quote-submit" disabled class="mt-4 w-full rounded bg-green-600 px-4 py-3 text-sm font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-40">
                            Save &amp; Print Quotation
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-8 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-xl font-bold text-gray-900">Recent Quotations</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase tracking-[0.2em] text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Contact</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Items</th>
                                <th class="px-4 py-3">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotations as $quotation)
                                @php
                                    $quotationVat = \App\Support\PhilippineVat::breakdown((float) $quotation->total_amount);
                                @endphp
                                <tr class="border-t border-gray-200">
                                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $quotation->customer_name ?: 'Customer not recorded' }}</td>
                                    <td class="px-4 py-3">{{ $quotation->customer_contact ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 font-bold text-green-600">₱{{ number_format($quotationVat['total'], 2) }}<span class="block text-xs font-normal text-gray-500">VAT included · ₱{{ number_format($quotationVat['vat'], 2) }}</span></td>
                                    <td class="px-4 py-3">{{ $quotation->items->count() }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('quotation.show', $quotation) }}" class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">View</a>
                                            <a href="{{ route('quotation.builds', $quotation) }}" class="rounded border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:border-green-600 hover:text-green-800">Build PC</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No quotations yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const cart = new Map();
            const cartItemsEl = document.getElementById('quote-cart-items');
            const emptyMsg = document.getElementById('quote-cart-empty-msg');
            const totalEl = document.getElementById('quote-cart-total');
            const netEl = document.getElementById('quote-cart-net');
            const vatEl = document.getElementById('quote-cart-vat');
            const cartJson = document.getElementById('quote-cart-json');
            const submitBtn = document.getElementById('quote-submit');
            const categoryFilter = document.getElementById('quote-category-filter');
            const productSearch = document.getElementById('quote-product-search');
            const vatRate = {{ \App\Support\PhilippineVat::RATE_PERCENT }};

            function applyProductFilters() {
                const categoryValue = categoryFilter ? categoryFilter.value : 'all';
                const searchValue = (productSearch ? productSearch.value : '').trim().toLowerCase();

                document.querySelectorAll('.quote-product-btn').forEach((btn) => {
                    const matchesCategory = categoryValue === 'all' || (btn.dataset.category || '') === categoryValue;
                    const matchesSearch = (btn.dataset.search || '').includes(searchValue);
                    btn.style.display = (matchesCategory && matchesSearch) ? '' : 'none';
                });
            }

            function money(value) {
                return '₱' + Number(value).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function render() {
                cartItemsEl.innerHTML = '';
                if (cart.size === 0) {
                    cartItemsEl.appendChild(emptyMsg);
                    totalEl.textContent = money(0);
                    netEl.textContent = money(0);
                    vatEl.textContent = money(0);
                    cartJson.value = '';
                    submitBtn.disabled = true;
                    return;
                }

                let total = 0;

                cart.forEach((item, id) => {
                    const subtotal = item.price * item.qty;
                    total += subtotal;

                    const row = document.createElement('div');
                    row.className = 'flex items-center justify-between gap-2 rounded border border-gray-200 p-2';
                    row.innerHTML = `
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-gray-900">${item.name}</p>
                            <p class="text-xs text-gray-500">${money(item.price)} × ${item.qty} = ${money(subtotal)}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" data-id="${id}" data-delta="-1" class="qty-btn h-6 w-6 rounded border border-gray-300 text-sm">−</button>
                            <button type="button" data-id="${id}" data-delta="1" class="qty-btn h-6 w-6 rounded border border-gray-300 text-sm">+</button>
                            <button type="button" data-id="${id}" class="remove-btn ml-2 text-xs font-semibold text-red-500">Remove</button>
                        </div>
                    `;
                    cartItemsEl.appendChild(row);
                });

                totalEl.textContent = money(total);
                const vat = Math.round(total * vatRate / (100 + vatRate) * 100) / 100;
                netEl.textContent = money(total - vat);
                vatEl.textContent = money(vat);
                cartJson.value = JSON.stringify(Array.from(cart, ([id, item]) => ({
                    product_id: Number(id),
                    quantity: item.qty,
                })));
                submitBtn.disabled = false;
            }

            document.querySelectorAll('.quote-product-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const existing = cart.get(id);
                    if (existing) {
                        existing.qty += 1;
                    } else {
                        cart.set(id, {
                            name: btn.dataset.name,
                            price: Number(btn.dataset.price),
                            qty: 1,
                        });
                    }
                    render();
                });
            });

            cartItemsEl.addEventListener('click', (event) => {
                const qtyBtn = event.target.closest('.qty-btn');
                const removeBtn = event.target.closest('.remove-btn');

                if (qtyBtn) {
                    const id = qtyBtn.dataset.id;
                    const item = cart.get(id);
                    const nextQty = item.qty + Number(qtyBtn.dataset.delta);
                    if (nextQty <= 0) {
                        cart.delete(id);
                    } else {
                        item.qty = nextQty;
                    }
                    render();
                }

                if (removeBtn) {
                    cart.delete(removeBtn.dataset.id);
                    render();
                }
            });

            if (categoryFilter) {
                categoryFilter.addEventListener('change', applyProductFilters);
            }

            if (productSearch) {
                productSearch.addEventListener('input', applyProductFilters);
            }
        })();
    </script>
</x-app-layout>
