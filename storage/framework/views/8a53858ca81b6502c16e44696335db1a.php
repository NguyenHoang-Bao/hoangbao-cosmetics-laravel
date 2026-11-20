<?php $__env->startSection('title', 'Quản lý Tài khoản'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Tài khoản</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Quản lý tài khoản</h5>
            <p class="text-secondary small mb-0">Tìm thấy <?php echo e($users->total()); ?> tài khoản.</p>
        </div>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-sm btn-rose">
            <i class="bi bi-person-plus"></i> Tạo tài khoản nhân viên
        </a>
    </div>

    
    <ul class="nav nav-tabs small mb-3">
        <li class="nav-item">
            <a href="<?php echo e(route('admin.users.index', array_merge($filters, ['role' => null]))); ?>"
               class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active fw-semibold' => empty($filters['role']), 'text-dark' => !empty($filters['role'])]); ?>">
                Tất cả <span class="badge bg-light text-dark border"><?php echo e($roleCounts->sum()); ?></span>
            </a>
        </li>
        <?php $__currentLoopData = \App\Models\User::ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.users.index', array_merge($filters, ['role' => $key]))); ?>"
                   class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active fw-semibold' => ($filters['role'] ?? '') === $key, 'text-dark' => ($filters['role'] ?? '') !== $key]); ?>">
                    <?php echo e($label); ?> <span class="badge bg-light text-dark border"><?php echo e($roleCounts[$key] ?? 0); ?></span>
                </a>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="row g-2 mb-3">
        <input type="hidden" name="role" value="<?php echo e($filters['role'] ?? ''); ?>">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tên, email, tên đăng nhập, SĐT..." value="<?php echo e($filters['search'] ?? ''); ?>">
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Trạng thái --</option>
                <option value="active" <?php if(($filters['status'] ?? '') === 'active'): echo 'selected'; endif; ?>>Hoạt động</option>
                <option value="blocked" <?php if(($filters['status'] ?? '') === 'blocked'): echo 'selected'; endif; ?>>Đã khóa</option>
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex gap-2">
            <button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-search"></i> Tìm</button>
            <?php if(array_filter($filters)): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th>Họ tên</th>
                    <th>Email / SĐT</th>
                    <th class="text-center">Vai trò</th>
                    <th class="text-center">Đơn hàng</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center"><?php echo e($users->firstItem() + $loop->index); ?></td>
                        <td>
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="fw-medium text-dark text-decoration-none"><?php echo e($user->name); ?></a>
                            <div class="text-secondary small">@ <?php echo e($user->username); ?></div>
                        </td>
                        <td>
                            <div><?php echo e($user->email); ?></div>
                            <div class="text-secondary small"><?php echo e($user->phone ?: '—'); ?></div>
                        </td>
                        <td class="text-center">
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'badge',
                                'bg-dark' => $user->isAdmin(),
                                'bg-info text-dark' => $user->isStaff(),
                                'bg-light text-dark border' => $user->isCustomer(),
                            ]); ?>"><?php echo e($user->role_label); ?></span>
                        </td>
                        <td class="text-center"><?php echo e($user->orders_count); ?></td>
                        <td class="text-center">
                            <?php if($user->isActive()): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Đã khóa</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap"><?php echo e($user->created_at?->format('d/m/Y')); ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="btn btn-sm btn-outline-secondary py-0" title="Xem"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm btn-outline-dark py-0" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <?php if (! ($user->isAdmin())): ?>
                                <?php echo $__env->make('admin.users._toggle-button', ['user' => $user, 'small' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Không tìm thấy tài khoản nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($users->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/users/index.blade.php ENDPATH**/ ?>