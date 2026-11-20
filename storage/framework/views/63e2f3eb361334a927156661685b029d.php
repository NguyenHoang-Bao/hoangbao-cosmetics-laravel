<?php $__env->startSection('title', 'Quản lý Thương hiệu'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Thương hiệu</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý thương hiệu</h5>
            <p class="text-secondary small mb-0">Tổng cộng <?php echo e($brands->total()); ?> thương hiệu.</p>
        </div>
        <a href="<?php echo e(route('admin.brands.create')); ?>" class="btn btn-sm btn-rose">
            <i class="bi bi-plus-lg"></i> Thêm thương hiệu
        </a>
    </div>

    <form method="GET" action="<?php echo e(route('admin.brands.index')); ?>" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tìm theo tên thương hiệu..." value="<?php echo e($search); ?>">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-search"></i> Tìm</button>
            <?php if($search): ?>
                <a href="<?php echo e(route('admin.brands.index')); ?>" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Logo</th>
                    <th>Tên thương hiệu</th>
                    <th>Slug</th>
                    <th class="text-center">Số sản phẩm</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center"><?php echo e($brands->firstItem() + $loop->index); ?></td>
                        <td class="text-center">
                            <?php if($brand->logo): ?>
                                <img src="<?php echo e($brand->logo); ?>" alt="<?php echo e($brand->name); ?>" class="thumb-sm bg-white" style="object-fit: contain;">
                            <?php else: ?>
                                <span class="text-secondary small">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-medium"><?php echo e($brand->name); ?></td>
                        <td><small class="text-secondary"><?php echo e($brand->slug); ?></small></td>
                        <td class="text-center">
                            <a href="<?php echo e(route('admin.products.index', ['brand_id' => $brand->id])); ?>" class="text-decoration-none">
                                <?php echo e($brand->products_count); ?>

                            </a>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="<?php echo e(route('admin.brands.edit', $brand)); ?>" class="btn btn-sm btn-outline-dark py-0">
                                <i class="bi bi-pencil"></i> Sửa
                            </a>
                            <form action="<?php echo e(route('admin.brands.destroy', $brand)); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu “<?php echo e($brand->name); ?>”?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger py-0"><i class="bi bi-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center py-4 text-secondary">Không tìm thấy thương hiệu nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($brands->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/brands/index.blade.php ENDPATH**/ ?>