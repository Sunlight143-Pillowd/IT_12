<footer class="store-footer">
    <div class="store-container">
        <div class="store-footer-main">
            <div class="store-footer-brand">
                <a href="<?php echo e(route('home')); ?>" aria-label="Computer Boss Davao home"><?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $attributes = $__attributesOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $component = $__componentOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__componentOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?></a>
            </div>

            <div>
                <h2>Shop</h2>
                <a href="<?php echo e(route('store.desktops')); ?>">Desktops</a>
                <a href="<?php echo e(route('store.laptops')); ?>">Laptops</a>
                <a href="<?php echo e(route('store.categories')); ?>">Categories</a>
                <a href="<?php echo e(route('buildpc.customer')); ?>">Build a PC</a>
            </div>

            <div>
                <h2>Get in touch</h2>
                <a href="tel:<?php echo e(config('store.phone')); ?>"><?php echo e(config('store.phone')); ?></a>
                <a href="mailto:admin@davaobosscomputer.com">admin@davaobosscomputer.com</a>
                <a href="https://www.facebook.com/computerboss.ph" target="_blank" rel="noopener noreferrer">Computer Boss Davao on Facebook</a>
            </div>

            <div>
                <h2>Visit the store</h2>
                <address><?php echo e(config('store.address')); ?></address>
                <a href="https://maps.google.com/?q=<?php echo e(urlencode(config('store.address'))); ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
            </div>
        </div>

        <p class="store-footer-copyright">© <?php echo e(date('Y')); ?> <?php echo e(config('store.name')); ?></p>
    </div>
</footer>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-jailani\IT_12-jailani\resources\views/layouts/footer.blade.php ENDPATH**/ ?>