
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'value', 'icon' => 'bi-bar-chart', 'color' => 'secondary']));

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

foreach (array_filter((['label', 'value', 'icon' => 'bi-bar-chart', 'color' => 'secondary']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="stat-card p-3">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="stat-label text-secondary fw-semibold text-uppercase"><?php echo e($label); ?></span>
        <i class="bi <?php echo e($icon); ?> stat-icon text-<?php echo e($color); ?>"></i>
    </div>
    <div class="fs-4 fw-bold mb-1 text-<?php echo e($color === 'danger' ? 'danger' : 'dark'); ?>"><?php echo e($value); ?></div>
    <div class="small text-secondary"><?php echo e($slot); ?></div>
</div>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/components/stat-card.blade.php ENDPATH**/ ?>