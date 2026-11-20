
<header class="admin-header sticky-top py-3 px-3 px-lg-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            
            <button class="btn btn-sm btn-outline-secondary d-md-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-label="Mở menu">
                <i class="bi bi-list"></i>
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-brand fw-bold text-dark fs-5 text-uppercase text-decoration-none">
                Hoàng Bảo <span class="text-rose">Admin</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            
            <a href="<?php echo e(url('/')); ?>" target="_blank"
               class="text-secondary text-decoration-none small d-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-up-right"></i>
                <span class="d-none d-md-inline">Xem website</span>
            </a>

            <div class="vr"></div>

            
            <div class="d-flex align-items-center gap-2">
                <div class="admin-avatar-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0">
                    <?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div class="d-none d-sm-block lh-sm">
                    <div class="fw-semibold" style="font-size:13px;">
                        <?php echo e(auth()->user()->name); ?>

                    </div>
                    <div class="text-secondary" style="font-size:11px;">
                        <?php echo e(auth()->user()->role_label); ?>

                    </div>
                </div>
            </div>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm d-flex align-items-center gap-1" style="color: var(--hb-rose); border: 1px solid var(--hb-rose);" title="Đăng xuất">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-lg-inline">Đăng xuất</span>
                </button>
            </form>
        </div>
    </div>
</header>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/partials/admin-header.blade.php ENDPATH**/ ?>