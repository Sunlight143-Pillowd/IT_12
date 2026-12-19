<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Quotation</h2>
            <a href="<?php echo e(route('quotation.index')); ?>" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Quotation List</a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <?php if(session('error')): ?>
                <p class="mb-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"><?php echo e(session('error')); ?></p>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <ul class="mb-6 list-disc rounded border border-red-200 bg-red-50 px-4 py-3 pl-8 text-sm text-red-700" role="alert">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2" aria-labelledby="quote-products-heading">
                    <h3 id="quote-products-heading" class="mb-4 text-xl font-bold text-gray-900">Select Products</h3>

                    <div class="mb-4">
                        <label for="quote-category-filter" class="mb-1 block text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500">Filter by category</label>
                        <select id="quote-category-filter" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                            <option value="all">All Categories</option>
                            <?php $__currentLoopData = $products->pluck('category')->filter()->unique()->sort()->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e(strtolower($category)); ?>"><?php echo e($category); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <label for="quote-product-search" class="sr-only">Search products</label>
                    <input id="quote-product-search" type="search" placeholder="Search products…" class="mb-4 w-full rounded border border-gray-300 px-3 py-2 text-sm">

                    <div id="quote-product-grid" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <button type="button"
                                    class="quote-product-btn rounded border border-gray-200 bg-gray-50 p-3 text-left transition hover:border-green-600 hover:bg-green-50"
                                    data-search="<?php echo e(strtolower($product->name.' '.$product->category.' '.($product->description ?? ''))); ?>"
                                    data-category="<?php echo e(strtolower($product->category)); ?>"
                                    data-id="<?php echo e($product->id); ?>"
                                    data-name="<?php echo e($product->name); ?>"
                                    data-description="<?php echo e($product->description); ?>"
                                    data-price="<?php echo e($product->price); ?>"
                                    aria-label="Add <?php echo e($product->name); ?> to quotation">
                                <span class="block text-sm font-bold text-gray-900"><?php echo e($product->name); ?></span>
                                <span class="mt-1 block text-xs text-gray-500"><?php echo e($product->category); ?></span>
                                <span class="mt-2 block text-sm font-bold text-green-700">₱<?php echo e(number_format($product->price, 2)); ?></span>
                                <span class="mt-2 block text-xs leading-5 text-gray-600"><?php echo e($product->description ?: 'No product description available.'); ?></span>
                                <span class="mt-3 block text-xs font-semibold text-green-700">Click to add to quotation</span>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">No in-stock products are available for quotations.</p>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm" aria-labelledby="quote-details-heading">
                    <h3 id="quote-details-heading" class="mb-4 text-xl font-bold text-gray-900">Quotation Details</h3>
                    <form method="POST" action="<?php echo e(route('quotation.store')); ?>" id="quote-form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="cart_json" id="quote-cart-json">
                        <label for="quote-prepared-by" class="mb-1 block text-sm font-semibold text-gray-700">Prepared by</label>
                        <input id="quote-prepared-by" type="text" value="<?php echo e($creatorName); ?>" readonly class="mb-3 w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                        <label for="quote-customer-name" class="sr-only">Customer name</label>
                        <input id="quote-customer-name" type="text" name="customer_name" value="<?php echo e(old('customer_name')); ?>" placeholder="Customer name" required class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <label for="quote-customer-address" class="sr-only">Customer address</label>
                        <input id="quote-customer-address" type="text" name="customer_address" placeholder="Address" maxlength="255" value="<?php echo e(old('customer_address')); ?>" class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <label for="quote-customer-contact" class="sr-only">Customer phone or email</label>
                        <input id="quote-customer-contact" type="text" name="customer_contact" value="<?php echo e(old('customer_contact')); ?>" placeholder="Phone or email" class="mb-3 w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <label for="quote-notes" class="sr-only">Quotation notes</label>
                        <textarea id="quote-notes" name="notes" rows="3" placeholder="Notes (optional)" class="mb-4 w-full rounded border border-gray-300 px-3 py-2 text-sm"><?php echo e(old('notes')); ?></textarea>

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

                        <button type="submit" id="quote-submit" disabled class="mt-4 w-full rounded bg-green-700 px-4 py-3 text-sm font-semibold text-white hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-40">
                            Save &amp; Print Quotation
                        </button>
                    </form>
                </section>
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
            const vatRate = <?php echo e(\App\Support\PhilippineVat::RATE_PERCENT); ?>;

            function applyProductFilters() {
                const categoryValue = categoryFilter.value;
                const searchValue = productSearch.value.trim().toLowerCase();

                document.querySelectorAll('.quote-product-btn').forEach((button) => {
                    const matchesCategory = categoryValue === 'all' || (button.dataset.category || '') === categoryValue;
                    const matchesSearch = (button.dataset.search || '').includes(searchValue);
                    button.style.display = matchesCategory && matchesSearch ? '' : 'none';
                });
            }

            function money(value) {
                return '₱' + Number(value).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function createButton(label, className, attributes) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = className;
                button.textContent = label;
                Object.entries(attributes).forEach(([name, value]) => button.setAttribute(name, value));

                return button;
            }

            function render() {
                cartItemsEl.replaceChildren();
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
                    row.className = 'flex items-start justify-between gap-2 rounded border border-gray-200 p-2';
                    const details = document.createElement('div');
                    details.className = 'min-w-0 flex-1';
                    const name = document.createElement('p');
                    name.className = 'font-semibold text-gray-900';
                    name.textContent = item.name;
                    details.appendChild(name);

                    if (item.description) {
                        const description = document.createElement('p');
                        description.className = 'mt-1 whitespace-pre-line text-xs text-gray-600';
                        description.textContent = item.description;
                        details.appendChild(description);
                    }

                    const price = document.createElement('p');
                    price.className = 'mt-1 text-xs text-gray-500';
                    price.textContent = `${money(item.price)} × ${item.qty} = ${money(subtotal)}`;
                    details.appendChild(price);

                    const controls = document.createElement('div');
                    controls.className = 'flex shrink-0 items-center gap-1';
                    controls.appendChild(createButton('−', 'qty-btn h-7 w-7 rounded border border-gray-300 text-sm', {
                        'data-id': id,
                        'data-delta': '-1',
                        'aria-label': `Decrease quantity for ${item.name}`,
                    }));
                    controls.appendChild(createButton('+', 'qty-btn h-7 w-7 rounded border border-gray-300 text-sm', {
                        'data-id': id,
                        'data-delta': '1',
                        'aria-label': `Increase quantity for ${item.name}`,
                    }));
                    controls.appendChild(createButton('Remove', 'remove-btn ml-1 text-xs font-semibold text-red-600', {
                        'data-id': id,
                    }));
                    row.append(details, controls);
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

            document.querySelectorAll('.quote-product-btn').forEach((button) => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const existing = cart.get(id);
                    if (existing) {
                        existing.qty += 1;
                    } else {
                        cart.set(id, {
                            name: button.dataset.name,
                            description: button.dataset.description || '',
                            price: Number(button.dataset.price),
                            qty: 1,
                        });
                    }
                    render();
                });
            });

            cartItemsEl.addEventListener('click', (event) => {
                const target = event.target;
                const qtyButton = target.closest('.qty-btn');
                const removeButton = target.closest('.remove-btn');

                if (qtyButton) {
                    const item = cart.get(qtyButton.dataset.id);
                    const nextQty = item.qty + Number(qtyButton.dataset.delta);
                    if (nextQty <= 0) {
                        cart.delete(qtyButton.dataset.id);
                    } else {
                        item.qty = nextQty;
                    }
                    render();
                }

                if (removeButton) {
                    cart.delete(removeButton.dataset.id);
                    render();
                }
            });

            categoryFilter.addEventListener('change', applyProductFilters);
            productSearch.addEventListener('input', applyProductFilters);
        })();
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\ADMIN\Desktop\IT14\IT_12\resources\views/quotation-create.blade.php ENDPATH**/ ?>