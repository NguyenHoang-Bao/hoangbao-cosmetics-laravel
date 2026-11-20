
<form action="<?php echo e(route('admin.users.toggleStatus', $user)); ?>" method="POST" class="d-inline"
      onsubmit="return confirm('<?php echo e($user->isActive() ? 'Khóa' : 'Mở khóa'); ?> tài khoản “<?php echo e($user->name); ?>”?')">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PATCH'); ?>
    <?php if($user->isActive()): ?>
        <button type="submit" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['btn btn-outline-warning', 'btn-sm py-0' => $small ?? false, 'btn-sm' => !($small ?? false)]); ?>" title="Khóa">
            <i class="bi bi-lock"></i><?php if (! ($small ?? false)): ?> Khóa tài khoản <?php endif; ?>
        </button>
    <?php else: ?>
        <button type="submit" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['btn btn-outline-success', 'btn-sm py-0' => $small ?? false, 'btn-sm' => !($small ?? false)]); ?>" title="Mở khóa">
            <i class="bi bi-unlock"></i><?php if (! ($small ?? false)): ?> Mở khóa <?php endif; ?>
        </button>
    <?php endif; ?>
</form>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/users/_toggle-button.blade.php ENDPATH**/ ?>