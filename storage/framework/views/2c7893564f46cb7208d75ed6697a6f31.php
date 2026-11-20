<?php $__env->startSection('title', 'Quản lý Sản phẩm'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Sản phẩm</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý sản phẩm</h5>
            <p class="text-secondary small mb-0">Tìm thấy <?php echo e($products->total()); ?> sản phẩm.</p>
        </div>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-sm btn-rose">
            <i class="bi bi-plus-lg"></i> Thêm sản phẩm
        </a>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.products.index')); ?>" class="row g-2 mb-3">
        <div class="col-12 col-xl-4">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tìm theo tên sản phẩm..." value="<?php echo e($filters['search'] ?? ''); ?>">
        </div>
        <div class="col-6 col-xl-4">
            <select name="category_id" class="form-select form-select-sm">
                <option value="">-- Danh mục --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if(($filters['category_id'] ?? '') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-6 col-xl-4">
            <select name="brand_id" class="form-select form-select-sm">
                <option value="">-- Thương hiệu --</option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand->id); ?>" <?php if(($filters['brand_id'] ?? '') == $brand->id): echo 'selected'; endif; ?>><?php echo e($brand->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-4 col-xl-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Trạng thái --</option>
                <option value="active" <?php if(($filters['status'] ?? '') === 'active'): echo 'selected'; endif; ?>>Đang bán</option>
                <option value="inactive" <?php if(($filters['status'] ?? '') === 'inactive'): echo 'selected'; endif; ?>>Ẩn</option>
            </select>
        </div>
        <div class="col-4 col-xl-3">
            <select name="stock" class="form-select form-select-sm">
                <option value="">-- Tồn kho --</option>
                <option value="in" <?php if(($filters['stock'] ?? '') === 'in'): echo 'selected'; endif; ?>>Còn hàng</option>
                <option value="low" <?php if(($filters['stock'] ?? '') === 'low'): echo 'selected'; endif; ?>>Sắp hết (&lt; 5)</option>
                <option value="out" <?php if(($filters['stock'] ?? '') === 'out'): echo 'selected'; endif; ?>>Hết hàng</option>
            </select>
        </div>
        <div class="col-4 col-xl-3">
            <select name="sort" class="form-select form-select-sm">
                <option value="newest" <?php if(($filters['sort'] ?? '') === 'newest'): echo 'selected'; endif; ?>>Mới nhất</option>
                <option value="price_asc" <?php if(($filters['sort'] ?? '') === 'price_asc'): echo 'selected'; endif; ?>>Giá ↑</option>
                <option value="price_desc" <?php if(($filters['sort'] ?? '') === 'price_desc'): echo 'selected'; endif; ?>>Giá ↓</option>
                <option value="name_asc" <?php if(($filters['sort'] ?? '') === 'name_asc'): echo 'selected'; endif; ?>>Tên A-Z</option>
                <option value="stock_asc" <?php if(($filters['sort'] ?? '') === 'stock_asc'): echo 'selected'; endif; ?>>Tồn kho ↑</option>
            </select>
        </div>
        <div class="col-12 col-xl-3 d-flex gap-2">
            <button class="btn btn-sm btn-dark flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            <?php if(array_filter($filters)): ?>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-sm btn-outline-secondary">Xóa</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Thương hiệu</th>
                    <th class="text-end">Giá bán</th>
                    <th class="text-center">Tồn kho</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center"><?php echo e($products->firstItem() + $loop->index); ?></td>
                        <td style="min-width: 260px;">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e($product->thumbnail_url); ?>" alt="" class="thumb-sm flex-shrink-0"
                                     onerror="this.onerror=null;this.src='<?php echo e(\App\Models\Product::PLACEHOLDER_IMAGE); ?>'">
                                <div>
                                    <a href="<?php echo e(route('admin.products.show', $product)); ?>" class="fw-medium text-dark text-decoration-none text-truncate-2">
                                        <?php echo e($product->name); ?>

                                    </a>
                                    <div class="text-secondary small">ID: <?php echo e($product->id); ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?php echo e($product->category?->name ?? '—'); ?></td>
                        <td><?php echo e($product->brand?->name ?? '—'); ?></td>
                        <td class="text-end text-nowrap">
                            <div class="fw-semibold text-danger"><?php echo e(number_format($product->price)); ?> đ</div>
                            <?php if($product->discount_percent > 0): ?>
                                <div class="small text-secondary text-decoration-line-through"><?php echo e(number_format($product->original_price)); ?> đ</div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'badge',
                                'bg-danger' => $product->stock <= 0,
                                'bg-warning text-dark' => $product->isLowStock(),
                                'bg-light text-dark border' => $product->stock >= 5,
                            ]); ?>"><?php echo e($product->stock); ?></span>
                        </td>
                        <td class="text-center">
                            <?php if($product->status === 'active'): ?>
                                <span class="badge bg-success">Đang bán</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="<?php echo e(route('admin.products.show', $product)); ?>" class="btn btn-sm btn-outline-secondary py-0" title="Xem"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-sm btn-outline-dark py-0" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger py-0" title="Xóa"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Không tìm thấy sản phẩm nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($products->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/products/index.blade.php ENDPATH**/ ?>