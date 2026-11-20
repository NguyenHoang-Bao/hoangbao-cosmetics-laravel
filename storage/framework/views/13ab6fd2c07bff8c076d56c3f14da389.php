
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['type' => 'success']));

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

foreach (array_filter((['type' => 'success']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $icons = [
        'success' => 'bi-check-circle',
        'danger'  => 'bi-exclamation-triangle',
        'warning' => 'bi-exclamation-circle',
        'info'    => 'bi-info-circle',
    ];
?>

<div <?php echo e($attributes->merge(['class' => "alert alert-{$type} alert-dismissible fade show d-flex align-items-start gap-2 py-2"])); ?> role="alert">
    <i class="bi <?php echo e($icons[$type] ?? 'bi-info-circle'); ?> mt-1"></i>
    <div class="flex-grow-1"><?php echo e($slot); ?></div>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Đóng"></button>
</div>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/components/alert.blade.php ENDPATH**/ ?>