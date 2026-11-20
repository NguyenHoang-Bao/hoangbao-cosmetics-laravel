<?php $__env->startSection('title', 'Tổng quan'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Tổng quan</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Tổng quan hệ thống</h5>
            <p class="text-secondary small mb-0">Thống kê doanh thu, đơn hàng, sản phẩm và tài khoản.</p>
        </div>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-sm btn-rose">
            <i class="bi bi-plus-lg"></i> Thêm sản phẩm
        </a>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Doanh thu','value' => number_format($stats['revenue']) . ' đ','icon' => 'bi-graph-up-arrow','color' => 'danger']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Doanh thu','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['revenue']) . ' đ'),'icon' => 'bi-graph-up-arrow','color' => 'danger']); ?>
                Từ <?php echo e($stats['orders_completed']); ?> đơn hoàn thành
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Đơn hàng','value' => $stats['orders_total'],'icon' => 'bi-receipt','color' => 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Đơn hàng','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['orders_total']),'icon' => 'bi-receipt','color' => 'warning']); ?>
                <span class="text-warning-emphasis fw-medium"><?php echo e($stats['orders_pending']); ?> chờ xác nhận</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Sản phẩm','value' => $stats['products_total'],'icon' => 'bi-box-seam','color' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Sản phẩm','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['products_total']),'icon' => 'bi-box-seam','color' => 'primary']); ?>
                Tồn kho: <?php echo e(number_format($stats['stock_total'])); ?> &middot;
                <span class="text-danger fw-medium"><?php echo e($stats['low_stock']); ?> sắp hết</span>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Tài khoản','value' => $stats['customers'],'icon' => 'bi-people','color' => 'success']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Tài khoản','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['customers']),'icon' => 'bi-people','color' => 'success']); ?>
                Khách hàng &middot; <?php echo e($stats['staffs']); ?> nhân viên
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-4">
        
        <div class="col-12 col-xl-7">
            <div class="border p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Doanh thu 6 tháng gần nhất</h6>
                    <span class="small text-secondary">Đơn hoàn thành</span>
                </div>
                <div class="bar-chart d-flex align-items-end">
                    <?php $__currentLoopData = $monthlyRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $revenue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bar-col d-flex flex-column align-items-center justify-content-end h-100">
                            <div class="bar-value text-secondary mb-1">
                                <?php echo e($revenue > 0 ? number_format($revenue / 1000) . 'k' : '0'); ?>

                            </div>
                            <div class="bar" style="height: <?php echo e(round($revenue / $maxRevenue * 100)); ?>%;"
                                 title="<?php echo e($month); ?>: <?php echo e(number_format($revenue)); ?> đ"></div>
                            <div class="bar-label text-secondary mt-1"><?php echo e($month); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="col-12 col-xl-5">
            <div class="border p-3 h-100">
                <h6 class="fw-bold mb-3">Đơn hàng theo trạng thái</h6>
                <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $count = $ordersByStatus[$key] ?? 0;
                        $percent = $stats['orders_total'] > 0 ? round($count / $stats['orders_total'] * 100) : 0;
                    ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <a href="<?php echo e(route('admin.orders.index', ['status' => $key])); ?>" class="text-dark text-decoration-none"><?php echo e($label); ?></a>
                            <span class="fw-semibold"><?php echo e($count); ?> <span class="text-secondary fw-normal">(<?php echo e($percent); ?>%)</span></span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-<?php echo e(\App\Models\Order::colorOf($key)); ?>" style="width: <?php echo e($percent); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        
        <div class="col-12 col-xl-6">
            <div class="border p-3 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-trophy text-warning"></i> Top 5 sản phẩm bán chạy</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Sản phẩm</th>
                                <th class="text-center">Đã bán</th>
                                <th class="text-end">Doanh số</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-center fw-bold"><?php echo e($loop->iteration); ?></td>
                                    <td>
                                        <?php if($item->product): ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?php echo e($item->product->thumbnail_url); ?>" class="thumb-sm" alt="">
                                                <a href="<?php echo e(route('admin.products.show', $item->product)); ?>" class="text-dark text-decoration-none text-truncate-2">
                                                    <?php echo e($item->product->name); ?>

                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-secondary">Sản phẩm đã bị xóa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-semibold"><?php echo e($item->total_sold); ?></td>
                                    <td class="text-end text-danger fw-semibold text-nowrap"><?php echo e(number_format($item->revenue)); ?> đ</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-secondary py-3">Chưa có dữ liệu bán hàng.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="col-12 col-xl-6">
            <div class="border p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-danger"></i> Sắp hết / hết hàng (&lt; 5)</h6>
                    <a href="<?php echo e(route('admin.products.index', ['stock' => 'low'])); ?>" class="small text-rose text-decoration-none">Xem tất cả →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Tồn kho</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-truncate" style="max-width: 260px;"><?php echo e($product->name); ?></td>
                                    <td class="text-center">
                                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['badge', 'bg-danger' => $product->stock <= 0, 'bg-warning text-dark' => $product->stock > 0]); ?>">
                                            <?php echo e($product->stock); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-sm btn-outline-dark py-0">Sửa</a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="3" class="text-center text-secondary py-3">Kho hàng ổn định.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
    <div class="border p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Đơn hàng mới nhất</h6>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="small text-rose text-decoration-none">Xem tất cả đơn →</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="fw-bold"><?php echo e($order->order_code); ?></td>
                            <td>
                                <div class="fw-medium"><?php echo e($order->customer_name); ?></div>
                                <div class="text-secondary small"><?php echo e($order->customer_phone); ?></div>
                            </td>
                            <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="text-end fw-semibold text-danger text-nowrap"><?php echo e(number_format($order->total_amount)); ?> đ</td>
                            <td class="text-center"><span class="badge bg-<?php echo e($order->status_color); ?>"><?php echo e($order->status_label); ?></span></td>
                            <td class="text-center">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-outline-dark py-0">Xem</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-3">Chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>