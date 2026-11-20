
<?php
    $menus = [
        ['route' => 'admin.dashboard',        'pattern' => 'admin.dashboard',    'icon' => 'bi-speedometer2', 'label' => 'Tổng quan'],
        ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'bi-grid',         'label' => 'Danh mục'],
        ['route' => 'admin.brands.index',     'pattern' => 'admin.brands.*',     'icon' => 'bi-award',        'label' => 'Thương hiệu'],
        ['route' => 'admin.products.index',   'pattern' => 'admin.products.*',   'icon' => 'bi-box-seam',     'label' => 'Sản phẩm'],
        ['route' => 'admin.orders.index',     'pattern' => 'admin.orders.*',     'icon' => 'bi-receipt',      'label' => 'Đơn hàng',  'badge' => $sidebarCounts['pending_orders'] ?? 0],
        ['route' => 'admin.users.index',      'pattern' => 'admin.users.*',      'icon' => 'bi-people',       'label' => 'Tài khoản'],
        ['route' => 'admin.contacts.index',   'pattern' => 'admin.contacts.*',   'icon' => 'bi-envelope',     'label' => 'Liên hệ',   'badge' => $sidebarCounts['unread_contacts'] ?? 0],
    ];
?>

<div class="admin-sidebar-wrap collapse d-md-block" id="adminSidebar">
    <div class="admin-panel p-3 mb-3 admin-sidebar">
        
        <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
            <div class="admin-avatar-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                <?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?>

            </div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate small"><?php echo e(auth()->user()->name); ?></div>
                <div class="text-secondary" style="font-size: 11px;"><?php echo e(auth()->user()->role_label); ?></div>
            </div>
        </div>

        <div class="menu-title fw-bold text-uppercase text-secondary mb-2">Chức năng quản trị</div>
        <nav class="nav flex-column">
            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($menu['route'])); ?>"
                   class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->routeIs($menu['pattern'])]); ?>">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi <?php echo e($menu['icon']); ?>"></i> <?php echo e($menu['label']); ?>

                    </span>
                    <?php if(!empty($menu['badge'])): ?>
                        <span class="badge bg-warning text-dark"><?php echo e($menu['badge']); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
    </div>
</div>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/partials/admin-sidebar.blade.php ENDPATH**/ ?>