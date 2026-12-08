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
<?php
    $paths = [
        'home' => 'M3 11l9-8 9 8M5 10v10h14V10',
        'calendar' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
        'user' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
        'newspaper' => 'M4 5h13v14H4zM17 9h3v10h-3M7 9h7M7 13h7M7 16h4',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'x-mark' => 'M6 6l12 12M18 6L6 18',
        'photo' => 'M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4',
        'clock' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
        'fire' => 'M12 21c4 0 6-3 6-6 0-5-6-12-6-12s1 5-2 7c-1-1-1-2-1-2s-3 3-3 7c0 3 2 6 6 6z',
        'chevron-left' => 'M15 5l-7 7 7 7',
        'chevron-right' => 'M9 5l7 7-7 7',
        'tag' => 'M3 12V3h9l9 9-9 9zM7.5 7.5h.01',
    ];
?>
<svg <?php echo e($attributes); ?> viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="<?php echo e($paths[$name] ?? ''); ?>" />
</svg>
<?php /**PATH E:\uas-framework\resources\views/components/icon.blade.php ENDPATH**/ ?>