<?php $__env->startSection('title', 'Đơn hàng ' . $order->order_code); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.orders.index')); ?>" class="text-secondary text-decoration-none">Đơn hàng</a></li>
    <li class="breadcrumb-item active"><?php echo e($order->order_code); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Đơn hàng <?php echo e($order->order_code); ?></h5>
            <div class="small text-secondary">Đặt lúc <?php echo e($order->created_at?->format('d/m/Y H:i')); ?></div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge fs-6 bg-<?php echo e($order->status_color); ?>"><?php echo e($order->status_label); ?></span>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Danh sách</a>
        </div>
    </div>

    <div class="row g-3">
        
        <div class="col-12 col-xl-8">
            <div class="border p-3">
                <h6 class="fw-bold mb-3">Sản phẩm trong đơn</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?php echo e($detail->product?->thumbnail_url ?? \App\Models\Product::PLACEHOLDER_IMAGE); ?>" class="thumb-sm" alt="">
                                            <span><?php echo e($detail->product?->name ?? 'Sản phẩm #' . $detail->product_id); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap"><?php echo e(number_format($detail->price)); ?> đ</td>
                                    <td class="text-center"><?php echo e($detail->quantity); ?></td>
                                    <td class="text-end fw-semibold text-nowrap"><?php echo e(number_format($detail->subtotal)); ?> đ</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Tổng thanh toán</th>
                                <th class="text-end text-danger fs-6 text-nowrap"><?php echo e(number_format($order->total_amount)); ?> đ</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            
            <div class="border p-3 mb-3">
                <h6 class="fw-bold mb-3">Thông tin nhận hàng</h6>
                <dl class="row small mb-0">
                    <dt class="col-4 text-secondary">Người nhận</dt><dd class="col-8"><?php echo e($order->customer_name); ?></dd>
                    <dt class="col-4 text-secondary">Điện thoại</dt><dd class="col-8"><?php echo e($order->customer_phone); ?></dd>
                    <dt class="col-4 text-secondary">Địa chỉ</dt><dd class="col-8"><?php echo e($order->customer_address); ?></dd>
                    <dt class="col-4 text-secondary">Thanh toán</dt><dd class="col-8"><?php echo e($order->payment_label); ?></dd>
                    <dt class="col-4 text-secondary">Tài khoản</dt>
                    <dd class="col-8">
                        <?php if($order->user): ?>
                            <a href="<?php echo e(route('admin.users.show', $order->user)); ?>" class="text-decoration-none"><?php echo e($order->user->email); ?></a>
                        <?php else: ?>
                            <span class="text-secondary">Khách vãng lai</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-4 text-secondary">Ghi chú</dt><dd class="col-8 mb-0"><?php echo e($order->note ?: '—'); ?></dd>
                </dl>
            </div>

            
            <div class="border p-3">
                <h6 class="fw-bold mb-3">Cập nhật trạng thái</h6>
                <?php if(count($order->nextStatuses()) > 0): ?>
                    <form action="<?php echo e(route('admin.orders.updateStatus', $order)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <select name="status" class="form-select form-select-sm mb-2 <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = $order->nextStatuses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $next): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($next); ?>"><?php echo e(\App\Models\Order::STATUSES[$next]); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block mb-2"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <button type="submit" class="btn btn-sm btn-rose w-100"
                                onclick="return confirm('Xác nhận cập nhật trạng thái đơn hàng?')">
                            <i class="bi bi-arrow-repeat"></i> Cập nhật
                        </button>
                    </form>
                    <div class="form-text">Quy trình: Chờ xác nhận → Đang xử lý → Đang giao → Hoàn thành (có thể Hủy trước khi hoàn thành).</div>
                <?php else: ?>
                    <p class="small text-secondary mb-0">Đơn hàng đã <strong><?php echo e(mb_strtolower($order->status_label)); ?></strong>, không thể thay đổi trạng thái.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>