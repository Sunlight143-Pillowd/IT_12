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
     <?php $__env->slot('title', null, []); ?> Checkout | Computer Boss Davao <?php $__env->endSlot(); ?>

    <?php
        $customerNameParts = explode(' ', trim((string) auth()->user()?->name), 2);
        $subtotalVat = \App\Support\PhilippineVat::breakdown((float) $subtotal);
    ?>

     <?php $__env->slot('header', null, []); ?> 
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-green-600">Order details</p>
            <h1 class="store-page-title">Checkout</h1>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <?php if($errors->any()): ?>
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('checkout.place-order')); ?>"
                  x-data="{
                      shippingChoice: <?php echo \Illuminate\Support\Js::from(old('fulfillment_method', 'pickup') === 'delivery' ? 'delivery' : 'pickup')->toHtml() ?>,
                      paymentMethod: <?php echo \Illuminate\Support\Js::from(old('payment_method', 'cash'))->toHtml() ?>,
                      subtotal: <?php echo \Illuminate\Support\Js::from((float) $subtotal)->toHtml() ?>,
                      vatRate: <?php echo \Illuminate\Support\Js::from(\App\Support\PhilippineVat::RATE_PERCENT)->toHtml() ?>,
                      shippingFee() {
                          return this.shippingChoice === 'pickup' ? 0 : null;
                      },
                      orderTotal() {
                          return this.subtotal + (this.shippingFee() ?? 0);
                      },
                      vatIncluded() {
                          return Math.round(this.orderTotal() * this.vatRate / (100 + this.vatRate) * 100) / 100;
                      }
                  }">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="fulfillment_method" :value="shippingChoice">
                <input type="hidden" name="shipping_zone" :value="shippingChoice === 'delivery' ? 'delivery_home' : ''">
                <input type="hidden" name="payment_method" value="cash" x-bind:disabled="shippingChoice === 'pickup'">

                <div class="grid gap-8 lg:grid-cols-2">
                    <section class="space-y-6">
                        <div>
                            <h3 class="mb-3 text-2xl font-black text-gray-900">Your order</h3>
                            <div class="border border-gray-200 bg-white p-5 sm:p-7">
                                <div class="flex justify-between border-b border-gray-200 pb-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    <span>Product</span>
                                    <span>Subtotal</span>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-center justify-between gap-4 py-4 text-sm">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <?php if($item['product']->image_path): ?>
                                                    <button type="button" class="store-image-view-trigger store-checkout-image-trigger"
                                                            aria-label="View larger photo of <?php echo e($item['product']->name); ?>"
                                                            @click="$dispatch('store-product-image-open', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                                                        <img src="<?php echo e(asset('storage/'.$item['product']->image_path)); ?>" alt="<?php echo e($item['product']->name); ?>" class="h-full w-full rounded-lg bg-gray-100 object-contain">
                                                    </button>
                                                <?php endif; ?>
                                                <span class="min-w-0 font-medium text-gray-800">
                                                    <?php echo e($item['product']->name); ?> <span class="text-gray-500">× <?php echo e($item['quantity']); ?></span>
                                                </span>
                                            </div>
                                            <span class="shrink-0 font-semibold text-gray-900">₱<?php echo e(number_format($item['line_total'], 2)); ?></span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <div class="space-y-3 border-t border-gray-200 pt-4 text-sm">
                                    <div class="flex justify-between gap-4 text-gray-600">
                                        <span>Items (VAT included)</span>
                                        <span>₱<?php echo e(number_format($subtotal, 2)); ?></span>
                                    </div>
                                    <div class="flex justify-between gap-4 text-gray-600">
                                        <span>Shipping</span>
                                        <span>
                                            <span x-show="shippingChoice === 'pickup'">₱0.00</span>
                                            <span x-cloak x-show="shippingChoice === 'delivery'">To be confirmed</span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between gap-4 border-t border-gray-100 pt-3 text-gray-600">
                                        <span x-text="shippingChoice === 'delivery' ? 'Amount before VAT and delivery' : 'Amount before VAT'">Amount before VAT</span>
                                        <span x-text="'₱' + (orderTotal() - vatIncluded()).toFixed(2)">₱<?php echo e(number_format($subtotalVat['net'], 2)); ?></span>
                                    </div>
                                    <div class="flex justify-between gap-4 text-gray-600">
                                        <span>VAT (12%, included)</span>
                                        <span x-text="'₱' + vatIncluded().toFixed(2)">₱<?php echo e(number_format($subtotalVat['vat'], 2)); ?></span>
                                    </div>
                                    <div class="flex justify-between gap-4 border-t border-gray-200 pt-3 text-base font-black text-gray-900">
                                        <span x-text="shippingChoice === 'delivery' ? 'Total before delivery fee' : 'Total (VAT included)'">Total (VAT included)</span>
                                        <span x-text="'₱' + orderTotal().toFixed(2)">₱<?php echo e(number_format($subtotalVat['total'], 2)); ?></span>
                                    </div>
                                    <p class="text-xs text-gray-500">Product prices and confirmed shipping fees include 12% Philippine VAT.</p>
                                </div>
                            </div>
                        </div>

                        <fieldset class="space-y-3">
                            <legend class="text-xl font-bold text-gray-900">Shipping</legend>
                            <label class="flex cursor-pointer items-start gap-3 border border-gray-200 bg-white p-4 text-sm text-gray-700 has-checked:border-green-600 has-checked:bg-green-50">
                                <input type="radio" value="delivery" x-model="shippingChoice" class="mt-0.5 border-gray-300 text-green-700 focus:ring-green-500">
                                <span><span class="block font-semibold">Delivery Home</span><span class="text-xs text-gray-500">Staff will confirm the delivery fee based on your address and items.</span></span>
                            </label>
                            <label class="flex cursor-pointer items-start gap-3 border border-gray-200 bg-white p-4 text-sm text-gray-700 has-checked:border-green-600 has-checked:bg-green-50">
                                <input type="radio" value="pickup" x-model="shippingChoice" class="mt-0.5 border-gray-300 text-green-700 focus:ring-green-500">
                                <span><span class="block font-semibold">Store pickup</span><span class="text-xs text-gray-500">No shipping fee.</span></span>
                            </label>
                        </fieldset>

                    </section>

                    <section>
                        <h3 class="mb-3 text-2xl font-black text-gray-900">Customer details</h3>
                        <div class="space-y-5 border border-gray-200 bg-white p-5 sm:p-7">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    First name <span class="text-red-600">*</span>
                                    <input type="text" name="first_name" value="<?php echo e(old('first_name', $customerNameParts[0] ?? '')); ?>" maxlength="128" required autocomplete="given-name"
                                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </label>
                                <label class="block text-sm font-medium text-gray-700">
                                    Last name <span class="text-red-600">*</span>
                                    <input type="text" name="last_name" value="<?php echo e(old('last_name', $customerNameParts[1] ?? '')); ?>" maxlength="128" required autocomplete="family-name"
                                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </label>
                            </div>

                            <div x-cloak x-show="shippingChoice === 'pickup'" x-transition class="space-y-2 border-t border-gray-100 pt-5">
                                <h4 class="text-lg font-bold text-gray-900">Pickup location</h4>
                                <p class="text-sm text-gray-700"><?php echo e(config('store.name')); ?></p>
                                <p class="text-sm text-gray-600"><?php echo e(config('store.address')); ?></p>
                            </div>

                            <div x-cloak x-show="shippingChoice === 'delivery'" x-transition class="space-y-5 border-t border-gray-100 pt-5">
                                <h4 class="text-lg font-bold text-gray-900">Shipping address</h4>
                                <p class="text-sm font-medium text-gray-700">Country / Region <span class="text-red-600">*</span><span class="mt-1 block font-normal">Philippines</span></p>

                                <label class="block text-sm font-medium text-gray-700">
                                    Street address <span class="text-red-600">*</span>
                                    <input type="text" name="address_line_1" value="<?php echo e(old('address_line_1')); ?>" maxlength="255" :required="shippingChoice === 'delivery'" autocomplete="address-line1" placeholder="House number and street name"
                                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </label>
                                <label class="block text-sm font-medium text-gray-700">
                                    Apartment, suite, unit, etc. <span class="font-normal text-gray-400">(optional)</span>
                                    <input type="text" name="address_line_2" value="<?php echo e(old('address_line_2')); ?>" maxlength="255" autocomplete="address-line2"
                                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </label>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="block text-sm font-medium text-gray-700">
                                        Town / City <span class="text-red-600">*</span>
                                        <input type="text" name="address_city" value="<?php echo e(old('address_city')); ?>" maxlength="255" :required="shippingChoice === 'delivery'" autocomplete="address-level2"
                                               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                    </label>
                                    <label class="block text-sm font-medium text-gray-700">
                                        Province <span class="font-normal text-gray-400">(optional)</span>
                                        <input type="text" name="address_province" value="<?php echo e(old('address_province')); ?>" maxlength="255" autocomplete="address-level1"
                                               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                    </label>
                                </div>

                                <label class="block text-sm font-medium text-gray-700">
                                    Postal code <span class="font-normal text-gray-400">(optional)</span>
                                    <input type="text" name="postal_code" value="<?php echo e(old('postal_code')); ?>" maxlength="20" autocomplete="postal-code"
                                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </label>
                            </div>

                            <label class="block text-sm font-medium text-gray-700">
                                Phone <span class="text-red-600">*</span>
                                <input type="tel" name="customer_phone" value="<?php echo e(old('customer_phone')); ?>" maxlength="40" required autocomplete="tel"
                                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                            </label>

                            <label class="block text-sm font-medium text-gray-700">
                                Email address <span class="font-normal text-gray-400">(optional)</span>
                                <input type="email" name="customer_email" value="<?php echo e(old('customer_email', auth()->user()?->email)); ?>" maxlength="255" autocomplete="email"
                                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                            </label>

                            <div x-cloak x-show="shippingChoice === 'delivery'" class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm text-gray-700">
                                <p class="font-semibold">Mode of payment</p>
                                <p class="mt-1">Cash only</p>
                            </div>
                            <label x-cloak x-show="shippingChoice === 'pickup'" class="block text-sm font-bold text-gray-900">
                                Mode of payment
                                <select name="payment_method" x-model="paymentMethod" x-bind:disabled="shippingChoice !== 'pickup'" required
                                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm font-normal shadow-sm focus:border-green-500 focus:ring-green-500">
                                    <?php $__currentLoopData = ['cash' => 'Cash', 'gcash' => 'GCash', 'bank_transfer' => 'Bank transfer', 'other' => 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>

                            <button type="submit" class="store-button store-button-dark w-full">
                                Place order
                            </button>
                            <p class="text-center text-xs leading-relaxed text-gray-500">Your order will be saved as pending until staff confirms it. Stock is deducted after acceptance.</p>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </div>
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
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-main (3)\IT_12-main\resources\views/store/checkout.blade.php ENDPATH**/ ?>