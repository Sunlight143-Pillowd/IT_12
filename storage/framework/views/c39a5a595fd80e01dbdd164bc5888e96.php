<?php
    $isHome = request()->routeIs('home');
    $account = Auth::user();
    $cartCount = array_sum(session('cart', []));
    $productLinks = [
        'store.desktops' => 'Desktops',
        'store.laptops' => 'Laptops',
        'store.accessories' => 'Accessories',
    ];
    $otherLinks = [
        'store.top-selling' => 'Top Selling',
        'buildpc.customer' => 'Build PC',
        'store.special-offers' => 'Special offers',
    ];
    $staffLinks = [
        ['inventory.manage', 'inventory.index', 'Inventory'],
        ['stock_in.manage', 'stock-in.index', 'Stock In'],
        ['sales.create', 'pos.index', 'POS'],
        ['quotations.manage', 'quotation.index', 'Quotations'],
        ['builds.manage', 'buildpc.index', 'Build PC'],
        ['customers.manage', 'customers.index', 'Customers'],
        ['suppliers.manage', 'suppliers.index', 'Suppliers'],
        ['warranty.verify', 'warranty.index', 'Warranty & Service'],
        ['expenses.manage', 'expenses.index', 'Expenses'],
        ['reports.view', 'reports.index', 'Reports'],
        ['staff.directory', 'employees.index', 'Staff Directory'],
    ];
?>

<a href="#main-content" class="store-skip-link">Skip to content</a>

<header class="store-header">
    <?php if (! ($account?->isEmployee())): ?>
        <div class="store-utility">
            <div class="store-container store-utility-inner">
                <span><?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'pin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'pin']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?> Davao City, Philippines</span>
                <a href="tel:<?php echo e(config('store.phone')); ?>"><?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?> <?php echo e(config('store.phone')); ?></a>
            </div>
        </div>

        <div class="store-container store-header-inner">
            <a href="<?php echo e(route('home')); ?>" class="store-brand-link" aria-label="Computer Boss Davao home">
                <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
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
<?php endif; ?>
            </a>

            <nav aria-label="<?php echo e($isHome ? 'Product navigation' : 'Primary navigation'); ?>" class="app-desktop-navigation store-navigation">
                <?php if (! ($isHome)): ?>
                    <a href="<?php echo e(route('home')); ?>" class="store-nav-link">Store</a>
                <?php endif; ?>

                <?php $__currentLoopData = $productLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routeName => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($routeName)); ?>" class="store-nav-link" <?php if(request()->routeIs($routeName)): ?> aria-current="page" <?php endif; ?>><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <details class="store-disclosure" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                    <summary class="<?php echo \Illuminate\Support\Arr::toCssClasses(['store-nav-link', 'store-nav-active' => request()->routeIs('store.categories', 'store.category')]); ?>">Categories <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'chevron-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?></summary>
                    <div class="store-menu store-category-menu">
                        <a href="<?php echo e(route('store.categories')); ?>" <?php if(request()->routeIs('store.categories')): ?> aria-current="page" <?php endif; ?>>All categories</a>
                        <?php $__currentLoopData = $navigationCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('store.category', ['categorySlug' => $category->slug])); ?>"
                               <?php if(request()->routeIs('store.category') && request()->route('categorySlug') === $category->slug): ?> aria-current="page" <?php endif; ?>><?php echo e($category->name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </details>

                <?php $__currentLoopData = $otherLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routeName => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($routeName)); ?>"
                       class="<?php echo \Illuminate\Support\Arr::toCssClasses(['store-nav-link', 'store-nav-offer' => $routeName === 'store.special-offers']); ?>"
                       <?php if(request()->routeIs($routeName) || ($routeName === 'buildpc.customer' && request()->routeIs('buildpc.customer.*'))): ?> aria-current="page" <?php endif; ?>><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="store-nav-link" <?php if(request()->routeIs('dashboard')): ?> aria-current="page" <?php endif; ?>><?php echo e($account->canManageOrders() ? 'Dashboard' : 'My Orders'); ?></a>
                <?php endif; ?>
            </nav>

            <div class="store-header-actions">
                <?php if(($account && ! $account->canManageOrders()) || $cartCount > 0): ?>
                    <a href="<?php echo e(route('cart.index')); ?>" class="store-cart-link"
                       aria-label="Shopping cart, <?php echo e($cartCount); ?> <?php echo e(Str::plural('item', $cartCount)); ?>"
                       <?php if(request()->routeIs('cart.*', 'checkout.*')): ?> aria-current="page" <?php endif; ?>>
                        <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'cart']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
                        <span><?php echo e($cartCount); ?></span>
                    </a>
                <?php endif; ?>

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="store-sign-in">Sign In</a>
                    <?php if(Route::has('register')): ?>
                        <a href="<?php echo e(route('register')); ?>" class="store-register">Register</a>
                    <?php endif; ?>
                <?php else: ?>
                    <details class="store-disclosure" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                        <summary class="store-account-trigger" aria-label="Account for <?php echo e($account->name); ?>">
                            <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
                            <span><?php echo e($account->name); ?></span>
                            <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'chevron-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
                        </summary>
                        <div class="store-menu store-account-menu">
                            <a href="<?php echo e(route('profile.edit')); ?>">Profile</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit">Log Out</button>
                            </form>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if($account?->isEmployee()): ?>
        <nav aria-label="Back office" class="store-staff-navigation store-staff-navigation-single">
            <div class="store-container store-staff-links">
                <?php if($account->isAdmin()): ?>
                    <span class="store-brand-link" role="img" aria-label="Computer Boss Davao">
                        <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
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
<?php endif; ?>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" class="store-brand-link" aria-label="Computer Boss Davao home">
                        <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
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
<?php endif; ?>
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('dashboard')); ?>" <?php if(request()->routeIs('dashboard')): ?> aria-current="page" <?php endif; ?>>Dashboard</a>
                <?php $__currentLoopData = $staffLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$permission, $routeName, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($permission === 'staff.directory' ? $account->is_active && $account->isEmployee() : $account->hasPermission($permission)): ?>
                        <a href="<?php echo e(route($routeName)); ?>" <?php if(request()->routeIs(Str::before($routeName, '.').'.*') && ! request()->routeIs('buildpc.customer*')): ?> aria-current="true" <?php endif; ?>><?php echo e($label); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <details class="store-disclosure store-staff-account" x-data @click.outside="$el.open = false" @keydown.escape.window="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
                    <summary class="store-account-trigger" aria-label="Account for <?php echo e($account->name); ?>">
                        <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
                        <span><?php echo e($account->name); ?></span>
                        <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'chevron-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
                    </summary>
                    <div class="store-menu store-account-menu">
                        <a href="<?php echo e(route('profile.edit')); ?>">Profile</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit">Log Out</button>
                        </form>
                    </div>
                </details>
            </div>
        </nav>
    <?php endif; ?>
</header>
<?php /**PATH C:\Users\ADMIN\Desktop\IT14\IT_12\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>