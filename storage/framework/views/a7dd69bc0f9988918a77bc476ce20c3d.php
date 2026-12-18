<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['category', 'allowUpload' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['category', 'allowUpload' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article class="store-category-card" x-data="{ preview: null }">
    <a href="<?php echo e($category['route']); ?>">
        <div class="store-category-media">
            <?php if($category['image_path']): ?>
                <img src="<?php echo e(asset('storage/'.$category['image_path'])); ?>" alt="" class="object-contain" loading="lazy">
            <?php else: ?>
                <template x-if="preview">
                    <img :src="preview" alt="" class="object-contain">
                </template>
                <span x-show="!preview" class="store-image-fallback"><?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'box']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'box']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?></span>
            <?php endif; ?>
        </div>
        <span class="store-category-label"><?php echo e($category['label']); ?> <?php if (isset($component)) { $__componentOriginal20d0f02a197ba5f09810c743e2b069f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.store.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('store.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $attributes = $__attributesOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__attributesOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7)): ?>
<?php $component = $__componentOriginal20d0f02a197ba5f09810c743e2b069f7; ?>
<?php unset($__componentOriginal20d0f02a197ba5f09810c743e2b069f7); ?>
<?php endif; ?></span>
    </a>

    <?php if($allowUpload && ! $category['image_path']): ?>
        <form method="POST" action="<?php echo e(route('inventory.categories.image', $category['slug'])); ?>" enctype="multipart/form-data" class="store-category-upload">
            <?php echo csrf_field(); ?>
            <label>
                <span>Upload Photo</span>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp" required class="sr-only"
                       @change="if (preview) URL.revokeObjectURL(preview); preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
            </label>
            <button type="submit" x-show="preview" x-cloak>Save Photo</button>
        </form>
    <?php endif; ?>
</article>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-jailani\IT_12-jailani\resources\views/components/store/category-card.blade.php ENDPATH**/ ?>