<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">Stock In from Delivery</h2>
            <a href="{{ route('inventory.index') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">Back to Inventory</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <p class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="mb-4 text-lg font-bold text-gray-900">Record Supplier Delivery</h3>
                <form method="POST" action="{{ route('stock-in.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <label class="text-sm font-semibold text-gray-700">Supplier
                            <select name="supplier_id" class="supplier-select mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal">
                                <option value="">Choose saved supplier or enter below</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" data-name="{{ $supplier->name }}" data-phone="{{ $supplier->phone }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            <input name="supplier_name" required value="{{ old('supplier_name') }}" placeholder="Supplier name" class="supplier-name mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal">
                        </label>
                        <label class="text-sm font-semibold text-gray-700">Supplier contact
                            <input name="supplier_contact" value="{{ old('supplier_contact') }}" class="supplier-contact mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal">
                        </label>
                        <label class="text-sm font-semibold text-gray-700">Invoice number
                            <input name="invoice_number" required value="{{ old('invoice_number') }}" class="mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal">
                        </label>
                        <label class="text-sm font-semibold text-gray-700">Date received
                            <input type="date" name="received_at" required value="{{ old('received_at', now()->toDateString()) }}" class="mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal">
                        </label>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="text-sm font-semibold text-gray-700">Delivery document
                            <input type="file" name="delivery_document" accept=".pdf,.jpg,.jpeg,.png,.webp" required class="mt-1 block w-full text-sm font-normal">
                        </label>
                        <label class="text-sm font-semibold text-gray-700">Before delivery photo
                            <input type="file" name="before_photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm font-normal">
                        </label>
                        <label class="text-sm font-semibold text-gray-700">After delivery photo
                            <input type="file" name="after_photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm font-normal">
                        </label>
                    </div>

                    <div>
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h4 class="font-bold text-gray-900">Delivered items</h4>
                            <button id="add-delivery-item" type="button" class="rounded border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Add item</button>
                        </div>
                        <div id="delivery-items" class="space-y-3">
                            <div class="delivery-item grid gap-3 rounded border border-gray-200 bg-gray-50 p-3 md:grid-cols-2 xl:grid-cols-5">
                                <label class="text-xs font-semibold text-gray-600">Product
                                    <select name="items[0][product_id]" required class="delivery-product mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                        <option value="">Select product</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" data-requires-serial="{{ $product->requires_serial ? '1' : '0' }}">{{ $product->name }}{{ $product->requires_serial ? ' · serial required' : '' }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Quantity
                                    <input type="number" name="items[0][quantity]" min="1" value="5" required class="delivery-quantity mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Unit cost
                                    <input type="number" name="items[0][unit_cost]" min="0" step="0.01" required class="mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Warranty (months)
                                    <input type="number" name="items[0][warranty_months]" min="0" max="1200" class="mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Lot code
                                    <input name="items[0][lot_code]" maxlength="100" class="delivery-lot mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Manufacture date
                                    <input type="date" name="items[0][manufactured_at]" class="delivery-manufactured-at mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600">Warranty end date
                                    <input type="date" name="items[0][warranty_ends_at]" class="delivery-warranty-ends-at mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                </label>
                                <label class="text-xs font-semibold text-gray-600 md:col-span-2">Serial numbers, one per line
                                    <textarea name="items[0][serial_numbers]" rows="5" class="delivery-serials mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm"></textarea>
                                </label>
                            </div>
                        </div>
                    </div>

                    <label class="block text-sm font-semibold text-gray-700">Delivery notes
                        <textarea name="notes" rows="2" class="mt-1 w-full rounded border border-gray-300 px-3 py-2 font-normal"></textarea>
                    </label>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Record delivery</button>
                    </div>
                </form>

                <template id="delivery-item-template">
                    <div class="delivery-item grid gap-3 rounded border border-gray-200 bg-gray-50 p-3 md:grid-cols-2 xl:grid-cols-4">
                        <label class="text-xs font-semibold text-gray-600">Product
                            <select required class="delivery-product mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                                <option value="">Select product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-requires-serial="{{ $product->requires_serial ? '1' : '0' }}">{{ $product->name }}{{ $product->requires_serial ? ' · serial required' : '' }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Quantity
                            <input type="number" min="1" value="5" required class="delivery-quantity mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Unit cost
                            <input type="number" min="0" step="0.01" required class="mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Warranty (months)
                            <input type="number" min="0" max="1200" class="mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Lot code
                            <input maxlength="100" class="delivery-lot mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Manufacture date
                            <input type="date" class="delivery-manufactured-at mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600">Warranty end date
                            <input type="date" class="delivery-warranty-ends-at mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-gray-600 md:col-span-2">Serial numbers, one per line
                            <textarea rows="5" class="delivery-serials mt-1 w-full rounded border border-gray-300 bg-white px-2 py-2 text-sm"></textarea>
                        </label>
                        <button type="button" class="remove-delivery-item justify-self-start text-xs font-semibold text-red-600">Remove item</button>
                    </div>
                </template>
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-lg font-bold text-gray-900">Recent deliveries</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr><th class="px-4 py-3">Received</th><th class="px-4 py-3">Supplier</th><th class="px-4 py-3">Invoice</th><th class="px-4 py-3">Items</th><th class="px-4 py-3">Invoice total (VAT incl.)</th><th class="px-4 py-3">Proof</th><th class="px-4 py-3">Actions</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($stockIns as $stockIn)
                                @php
                                    $invoiceTotal = $stockIn->items->sum(fn ($item): float => (float) $item->unit_cost * $item->quantity);
                                    $invoiceVat = \App\Support\PhilippineVat::breakdown((float) $invoiceTotal);
                                @endphp
                                <tr class="border-t border-gray-200 align-top">
                                    <td class="px-4 py-3">{{ $stockIn->received_at->format('M j, Y') }}</td>
                                    <td class="px-4 py-3 font-semibold">{{ $stockIn->supplier_name }}</td>
                                    <td class="px-4 py-3">{{ $stockIn->invoice_number }}</td>
                                    <td class="px-4 py-3">{{ $stockIn->items->map(fn ($item) => $item->product->name.' × '.$item->quantity)->join(', ') }}</td>
                                    <td class="px-4 py-3 font-semibold">₱{{ number_format($invoiceVat['total'], 2) }}<span class="mt-1 block text-xs font-normal text-gray-500">VAT included: ₱{{ number_format($invoiceVat['vat'], 2) }}</span></td>
                                    <td class="px-4 py-3">
                                        @if ($stockIn->delivery_document_path)
                                            <a class="font-semibold text-green-700 hover:underline" href="{{ asset('storage/'.$stockIn->delivery_document_path) }}" target="_blank" rel="noopener">Document</a>
                                        @endif
                                        @foreach (['before_photo_path' => 'Before photo', 'after_photo_path' => 'After photo'] as $field => $label)
                                            @if ($stockIn->{$field})
                                                <a class="ml-2 font-semibold text-green-700 hover:underline" href="{{ asset('storage/'.$stockIn->{$field}) }}" target="_blank" rel="noopener">{{ $label }}</a>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('stock-in.edit', $stockIn) }}" class="rounded border border-green-200 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-50">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No supplier deliveries recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($stockIns->hasPages())
                    <div class="border-t border-gray-100 px-5 py-3">{{ $stockIns->links() }}</div>
                @endif
            </section>
        </div>
    </div>

    <script>
        (() => {
            const itemsContainer = document.getElementById('delivery-items');
            const itemTemplate = document.getElementById('delivery-item-template');
            let nextItemIndex = 1;

            function updateSerialRequirement(item) {
                const product = item.querySelector('.delivery-product');
                const serials = item.querySelector('.delivery-serials');
                const requiresSerial = product.selectedOptions[0]?.dataset.requiresSerial === '1';
                serials.required = requiresSerial;
                serials.placeholder = requiresSerial ? 'Required: one serial per unit' : 'Optional: one serial per unit';
            }

            function addItem() {
                const item = itemTemplate.content.firstElementChild.cloneNode(true);
                const fieldNames = {
                    '.delivery-product': 'product_id',
                    '.delivery-quantity': 'quantity',
                    'input[type="number"][min="0"]': 'unit_cost',
                    'input[type="number"][max="1200"]': 'warranty_months',
                    '.delivery-serials': 'serial_numbers',
                    '.delivery-lot': 'lot_code',
                    '.delivery-manufactured-at': 'manufactured_at',
                    '.delivery-warranty-ends-at': 'warranty_ends_at',
                };

                Object.entries(fieldNames).forEach(([selector, name]) => {
                    item.querySelector(selector).name = `items[${nextItemIndex}][${name}]`;
                });

                nextItemIndex += 1;
                itemsContainer.appendChild(item);
                updateSerialRequirement(item);
            }

            document.getElementById('add-delivery-item').addEventListener('click', addItem);
            document.querySelector('.supplier-select')?.addEventListener('change', (event) => {
                const option = event.target.selectedOptions[0];
                document.querySelector('.supplier-name').value = option?.dataset.name ?? '';
                document.querySelector('.supplier-contact').value = option?.dataset.phone ?? '';
            });
            itemsContainer.addEventListener('change', (event) => {
                if (event.target.matches('.delivery-product')) {
                    updateSerialRequirement(event.target.closest('.delivery-item'));
                }
            });
            itemsContainer.addEventListener('click', (event) => {
                if (event.target.matches('.remove-delivery-item')) {
                    event.target.closest('.delivery-item').remove();
                }
            });
            updateSerialRequirement(itemsContainer.querySelector('.delivery-item'));
        })();
    </script>
</x-app-layout><div>
    <!-- Well begun is half done. - Aristotle -->
</div>
