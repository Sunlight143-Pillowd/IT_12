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
            <h2 class="text-xl font-semibold leading-tight text-gray-800"><?php echo e(__('Quotations')); ?></h2>
            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('quotation.create')); ?>" class="rounded bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-800">Create Quotation</a>
                <a href="<?php echo e(route('dashboard')); ?>" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Dashboard</a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <ul class="mb-6 list-disc rounded border border-red-200 bg-red-50 px-4 py-3 pl-8 text-sm text-red-700" role="alert">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm" aria-labelledby="quotation-list-heading">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h3 id="quotation-list-heading" class="text-xl font-bold text-gray-900">Quotation List</h3>
                        <p class="mt-1 text-sm text-gray-500">Search quotations by customer, contact, creator, notes, or quotation number.</p>
                    </div>
                    <form method="GET" action="<?php echo e(route('quotation.index')); ?>" class="flex w-full gap-2 sm:w-auto">
                        <label for="quotation-search" class="sr-only">Search quotations</label>
                        <input id="quotation-search" type="search" name="search" value="<?php echo e($search); ?>" placeholder="Search quotations" class="min-w-0 flex-1 rounded border border-gray-300 px-3 py-2 text-sm sm:w-72">
                        <button type="submit" class="rounded border border-green-700 bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Search</button>
                        <?php if($search !== ''): ?>
                            <a href="<?php echo e(route('quotation.index')); ?>" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-gray-500">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase tracking-[0.15em] text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Quote #</th>
                                <th class="px-4 py-3">Created</th>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Contact</th>
                                <th class="px-4 py-3">Prepared By</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Items</th>
                                <th class="px-4 py-3">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quotation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php ($quotationVat = \App\Support\PhilippineVat::breakdown((float) $quotation->total_amount)); ?>
                                <tr class="border-t border-gray-200">
                                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-gray-900">#<?php echo e($quotation->id); ?></td>
                                    <td class="whitespace-nowrap px-4 py-3"><?php echo e($quotation->created_at->format('M j, Y')); ?></td>
                                    <td class="px-4 py-3 font-semibold text-gray-900"><?php echo e($quotation->customer_name ?: 'Customer not recorded'); ?></td>
                                    <td class="px-4 py-3"><?php echo e($quotation->customer_contact ?: 'N/A'); ?></td>
                                    <td class="px-4 py-3"><?php echo e($quotation->employee?->name ?: 'Not recorded'); ?></td>
                                    <td class="whitespace-nowrap px-4 py-3 font-bold text-green-700">
                                        ₱<?php echo e(number_format($quotationVat['total'], 2)); ?>

                                        <span class="block text-xs font-normal text-gray-500">VAT included · ₱<?php echo e(number_format($quotationVat['vat'], 2)); ?></span>
                                    </td>
                                    <td class="px-4 py-3"><?php echo e($quotation->items_count); ?></td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="<?php echo e(route('quotation.show', $quotation)); ?>" class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">View</a>
                                            <a href="<?php echo e(route('quotation.builds', $quotation)); ?>" class="rounded border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:border-green-600 hover:text-green-800">Build PC</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        <?php echo e($search !== '' ? 'No quotations match your search.' : 'No quotations yet.'); ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    <?php echo e($quotations->links()); ?>

                </div>
            </section>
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
<?php /**PATH C:\Users\ADMIN\Desktop\IT14\IT_12\resources\views/quotations.blade.php ENDPATH**/ ?>