<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.products.index')); ?>" class="text-secondary text-decoration-none">Sản phẩm</a></li>
    <li class="breadcrumb-item active">Chi tiết #<?php echo e($product->id); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <h5 class="fw-bold mb-0">Chi tiết sản phẩm</h5>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-sm btn-rose"><i class="bi bi-pencil"></i> Sửa</a>
            <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST"
                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Xóa</button>
            </form>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Danh sách</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-md-4 text-center">
            <img src="<?php echo e($product->thumbnail_url); ?>" alt="<?php echo e($product->name); ?>" class="thumb-lg bg-white"
                 onerror="this.onerror=null;this.src='<?php echo e(\App\Models\Product::PLACEHOLDER_IMAGE); ?>'">
        </div>
        <div class="col-12 col-md-8">
            <h4 class="fw-bold"><?php echo e($product->name); ?></h4>
            <div class="mb-3">
                <?php if($product->status === 'active'): ?>
                    <span class="badge bg-success">Đang bán</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Ẩn</span>
                <?php endif; ?>
                <?php if($product->stock <= 0): ?>
                    <span class="badge bg-danger">Hết hàng</span>
                <?php elseif($product->isLowStock()): ?>
                    <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-baseline gap-2 mb-3">
                <span class="fs-4 fw-bold text-danger"><?php echo e(number_format($product->price)); ?> đ</span>
                <?php if($product->discount_percent > 0): ?>
                    <span class="text-secondary text-decoration-line-through"><?php echo e(number_format($product->original_price)); ?> đ</span>
                    <span class="badge bg-danger">-<?php echo e($product->discount_percent); ?>%</span>
                <?php endif; ?>
            </div>

            <table class="table table-bordered mb-3">
                <tbody>
                    <tr><th class="table-light" style="width: 180px;">Danh mục</th><td><?php echo e($product->category?->name ?? '—'); ?></td></tr>
                    <tr><th class="table-light">Thương hiệu</th><td><?php echo e($product->brand?->name ?? '—'); ?></td></tr>
                    <tr><th class="table-light">Slug</th><td><small class="text-secondary"><?php echo e($product->slug); ?></small></td></tr>
                    <tr><th class="table-light">Tồn kho</th><td><?php echo e($product->stock); ?></td></tr>
                    <tr><th class="table-light">Đã bán</th><td><?php echo e((int) $product->total_sold); ?> sản phẩm (<?php echo e($product->order_details_count); ?> lượt đặt)</td></tr>
                    <tr><th class="table-light">Ngày tạo</th><td><?php echo e($product->created_at?->format('d/m/Y H:i')); ?></td></tr>
                    <tr><th class="table-light">Cập nhật</th><td><?php echo e($product->updated_at?->format('d/m/Y H:i')); ?></td></tr>
                </tbody>
            </table>

            
            <?php
                $details = [
                    ['icon' => 'bi-card-text',   'title' => 'Mô tả',      'value' => $product->description, 'empty' => 'Chưa có mô tả.'],
                    ['icon' => 'bi-stars',       'title' => 'Công dụng',  'value' => $product->usage,       'empty' => 'Chưa có thông tin công dụng.'],
                    ['icon' => 'bi-droplet-half','title' => 'Thành phần', 'value' => $product->ingredients, 'empty' => 'Chưa có thông tin thành phần.'],
                ];
            ?>

            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <h6 class="fw-bold mt-3"><i class="bi <?php echo e($detail['icon']); ?>"></i> <?php echo e($detail['title']); ?></h6>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['border p-3 bg-light small', 'text-secondary fst-italic' => empty($detail['value'])]); ?>"
                     style="white-space: pre-line;"><?php echo e($detail['value'] ?: $detail['empty']); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/products/show.blade.php ENDPATH**/ ?>