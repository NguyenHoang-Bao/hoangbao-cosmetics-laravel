<?php $__env->startSection('title', 'Thêm Thương hiệu'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.brands.index')); ?>" class="text-secondary text-decoration-none">Thương hiệu</a></li>
    <li class="breadcrumb-item active">Thêm mới</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center mb-3 pb-2">
        <h5 class="fw-bold mb-0">Thêm thương hiệu mới</h5>
        <a href="<?php echo e(route('admin.brands.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
    </div>

    
    <form action="<?php echo e(route('admin.brands.store')); ?>" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('admin.brands._form', ['brand' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-rose"><i class="bi bi-check-lg"></i> Thêm thương hiệu</button>
            <a href="<?php echo e(route('admin.brands.index')); ?>" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/brands/create.blade.php ENDPATH**/ ?>