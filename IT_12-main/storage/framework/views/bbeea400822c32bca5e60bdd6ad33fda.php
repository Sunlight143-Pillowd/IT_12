<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e($title ?? config('app.name', 'Computer Boss Davao')); ?></title>

        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans antialiased">
        <div class="app-shell">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="app-page-heading">
                    <div class="store-container">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main id="main-content" class="flex-1" tabindex="-1">
                <?php echo e($slot); ?>

            </main>
            <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php if(request()->routeIs('home', 'store.*', 'cart.*', 'checkout.*', 'buildpc.customer', 'buildpc.customer.*')): ?>
            <?php if (isset($component)) { $__componentOriginale5ab53879a08daa914bae3dbe0698337 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5ab53879a08daa914bae3dbe0698337 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.image-viewer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.image-viewer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5ab53879a08daa914bae3dbe0698337)): ?>
<?php $attributes = $__attributesOriginale5ab53879a08daa914bae3dbe0698337; ?>
<?php unset($__attributesOriginale5ab53879a08daa914bae3dbe0698337); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5ab53879a08daa914bae3dbe0698337)): ?>
<?php $component = $__componentOriginale5ab53879a08daa914bae3dbe0698337; ?>
<?php unset($__componentOriginale5ab53879a08daa914bae3dbe0698337); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal32c6885ba1e8ead80bf26c7c5a1c991b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal32c6885ba1e8ead80bf26c7c5a1c991b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.buying-assistant','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.buying-assistant'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal32c6885ba1e8ead80bf26c7c5a1c991b)): ?>
<?php $attributes = $__attributesOriginal32c6885ba1e8ead80bf26c7c5a1c991b; ?>
<?php unset($__attributesOriginal32c6885ba1e8ead80bf26c7c5a1c991b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal32c6885ba1e8ead80bf26c7c5a1c991b)): ?>
<?php $component = $__componentOriginal32c6885ba1e8ead80bf26c7c5a1c991b; ?>
<?php unset($__componentOriginal32c6885ba1e8ead80bf26c7c5a1c991b); ?>
<?php endif; ?>
        <?php endif; ?>
    </body>
</html>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-main (3)\IT_12-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>