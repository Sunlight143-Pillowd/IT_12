<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name']));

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

foreach (array_filter((['name']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<svg <?php echo e($attributes->merge(['class' => 'store-icon'])); ?> viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <?php switch($name):
        case ('arrow-right'): ?>
            <path d="M4 12h15m-6-6 6 6-6 6" />
            <?php break; ?>
        <?php case ('arrow-left'): ?>
            <path d="M20 12H5m6-6-6 6 6 6" />
            <?php break; ?>
        <?php case ('chevron-down'): ?>
            <path d="m6 9 6 6 6-6" />
            <?php break; ?>
        <?php case ('pin'): ?>
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" />
            <?php break; ?>
        <?php case ('phone'): ?>
            <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-1.5 2a14 14 0 0 1-7.5-7.5L9 8 7 3Z" />
            <?php break; ?>
        <?php case ('cart'): ?>
            <path d="M3 4h2l2.1 9.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.76L18.9 7H6.1" />
            <circle cx="10" cy="18" r="1.25" />
            <circle cx="17" cy="18" r="1.25" />
            <?php break; ?>
        <?php case ('user'): ?>
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2" />
            <?php break; ?>
        <?php case ('box'): ?>
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5M12 12v9" />
            <?php break; ?>
        <?php case ('bolt'): ?>
            <path d="m13.5 2-9 12h6l-1 8 10-12h-6l1-8Z" fill="currentColor" stroke="none" />
            <?php break; ?>
    <?php endswitch; ?>
</svg>
<?php /**PATH C:\Users\MYPC\Downloads\IT_12-jailani\IT_12-jailani\resources\views/components/store/icon.blade.php ENDPATH**/ ?>