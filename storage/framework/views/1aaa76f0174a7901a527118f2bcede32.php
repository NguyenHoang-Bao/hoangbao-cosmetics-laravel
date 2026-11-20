<?php $__env->startSection('title', 'Quản lý Đơn hàng'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Đơn hàng</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý đơn hàng</h5>
            <p class="text-secondary small mb-0">Tìm thấy <?php echo e($orders->total()); ?> đơn hàng.</p>
        </div>
    </div>

    
    <ul class="nav nav-tabs small mb-3 flex-nowrap overflow-auto">
        <li class="nav-item">
            <a href="<?php echo e(route('admin.orders.index', array_merge($filters, ['status' => null]))); ?>"
               class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active fw-semibold' => empty($filters['status']), 'text-dark' => !empty($filters['status'])]); ?>">Tất cả</a>
        </li>
        <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.orders.index', array_merge($filters, ['status' => $key]))); ?>"
                   class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link text-nowrap', 'active fw-semibold' => ($filters['status'] ?? '') === $key, 'text-dark' => ($filters['status'] ?? '') !== $key]); ?>"><?php echo e($label); ?></a>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="row g-2 mb-3">
        <input type="hidden" name="status" value="<?php echo e($filters['status'] ?? ''); ?>">
        <div class="col-12 col-lg-4">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Mã đơn, tên hoặc SĐT khách..." value="<?php echo e($filters['search'] ?? ''); ?>">
        </div>
        <div class="col-6 col-lg-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text">Từ</span>
                <input type="date" name="from" class="form-control" value="<?php echo e($filters['from'] ?? ''); ?>">
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text">Đến</span>
                <input type="date" name="to" class="form-control" value="<?php echo e($filters['to'] ?? ''); ?>">
            </div>
        </div>
        <div class="col-12 col-lg-2 d-flex gap-2">
            <button class="btn btn-sm btn-dark flex-grow-1" type="submit"><i class="bi bi-search"></i> Tìm</button>
            <?php if(array_filter($filters)): ?>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary">Xóa</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th class="text-center">Số SP</th>
                    <th class="text-end">Tổng tiền</th>
                    <th class="text-center">Thanh toán</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold text-nowrap"><?php echo e($order->order_code); ?></td>
                        <td>
                            <div class="fw-medium"><?php echo e($order->customer_name); ?></div>
                            <div class="text-secondary small"><?php echo e($order->customer_phone); ?></div>
                        </td>
                        <td class="text-nowrap"><?php echo e($order->created_at?->format('d/m/Y H:i')); ?></td>
                        <td class="text-center"><?php echo e($order->details_count); ?></td>
                        <td class="text-end fw-semibold text-danger text-nowrap"><?php echo e(number_format($order->total_amount)); ?> đ</td>
                        <td class="text-center"><span class="badge bg-light text-dark border"><?php echo e($order->payment_method); ?></span></td>
                        <td class="text-center"><span class="badge bg-<?php echo e($order->status_color); ?>"><?php echo e($order->status_label); ?></span></td>
                        <td class="text-center">
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-outline-dark py-0">
                                <i class="bi bi-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Không có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($orders->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>