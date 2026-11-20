<?php $__env->startSection('title', 'Sửa Danh mục'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.categories.index')); ?>" class="text-secondary text-decoration-none">Danh mục</a></li>
    <li class="breadcrumb-item active">Sửa</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center mb-3 pb-2">
        <h5 class="fw-bold mb-0">Sửa danh mục: <?php echo e($category->name); ?></h5>
        <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
    </div>

    <form action="<?php echo e(route('admin.categories.update', $category)); ?>" method="POST" style="max-width: 600px;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('admin.categories._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-rose"><i class="bi bi-check-lg"></i> Cập nhật</button>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/categories/edit.blade.php ENDPATH**/ ?>