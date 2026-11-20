<?php $__env->startSection('title', 'Hòm thư Liên hệ'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Liên hệ</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <div>
            <h5 class="fw-bold mb-1">Hòm thư liên hệ / góp ý</h5>
            <p class="text-secondary small mb-0">Tìm thấy <?php echo e($contacts->total()); ?> liên hệ.</p>
        </div>
    </div>

    <form method="GET" action="<?php echo e(route('admin.contacts.index')); ?>" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Tên, email hoặc tiêu đề..." value="<?php echo e($filters['search'] ?? ''); ?>">
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Trạng thái --</option>
                <?php $__currentLoopData = \App\Models\Contact::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if(($filters['status'] ?? '') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex gap-2">
            <button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-search"></i> Tìm</button>
            <?php if(array_filter($filters)): ?>
                <a href="<?php echo e(route('admin.contacts.index')); ?>" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Người gửi</th>
                    <th>Tiêu đề / Nội dung</th>
                    <th>Ngày gửi</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['fw-semibold' => $contact->status === 'unread']); ?>">
                        <td>
                            <div><?php echo e($contact->name); ?></div>
                            <div class="text-secondary small fw-normal"><?php echo e($contact->email); ?></div>
                        </td>
                        <td style="max-width: 360px;">
                            <div><?php echo e($contact->subject ?: '(Không có tiêu đề)'); ?></div>
                            <div class="text-secondary small fw-normal text-truncate"><?php echo e($contact->message); ?></div>
                        </td>
                        <td class="text-nowrap fw-normal"><?php echo e($contact->created_at?->format('d/m/Y H:i')); ?></td>
                        <td class="text-center"><span class="badge bg-<?php echo e($contact->status_color); ?>"><?php echo e($contact->status_label); ?></span></td>
                        <td class="text-center text-nowrap">
                            <a href="<?php echo e(route('admin.contacts.show', $contact)); ?>" class="btn btn-sm btn-outline-dark py-0"><i class="bi bi-eye"></i> Xem</a>
                            <form action="<?php echo e(route('admin.contacts.destroy', $contact)); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa liên hệ này?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger py-0"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Chưa có liên hệ nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($contacts->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/contacts/index.blade.php ENDPATH**/ ?>