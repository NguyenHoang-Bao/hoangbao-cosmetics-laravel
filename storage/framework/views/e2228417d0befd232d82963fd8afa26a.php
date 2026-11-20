<?php $__env->startSection('title', 'Chi tiết Liên hệ'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.contacts.index')); ?>" class="text-secondary text-decoration-none">Liên hệ</a></li>
    <li class="breadcrumb-item active">#<?php echo e($contact->id); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2">
        <h5 class="fw-bold mb-0"><?php echo e($contact->subject ?: '(Không có tiêu đề)'); ?></h5>
        <a href="<?php echo e(route('admin.contacts.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Danh sách</a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="border p-3 bg-light" style="white-space: pre-line;"><?php echo e($contact->message); ?></div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="border p-3 mb-3">
                <dl class="row small mb-0">
                    <dt class="col-4 text-secondary">Người gửi</dt><dd class="col-8"><?php echo e($contact->name); ?></dd>
                    <dt class="col-4 text-secondary">Email</dt><dd class="col-8 text-break"><a href="mailto:<?php echo e($contact->email); ?>"><?php echo e($contact->email); ?></a></dd>
                    <dt class="col-4 text-secondary">Điện thoại</dt><dd class="col-8"><?php echo e($contact->phone ?: '—'); ?></dd>
                    <dt class="col-4 text-secondary">Ngày gửi</dt><dd class="col-8 mb-0"><?php echo e($contact->created_at?->format('d/m/Y H:i')); ?></dd>
                </dl>
            </div>
            <form action="<?php echo e(route('admin.contacts.updateStatus', $contact)); ?>" method="POST" class="border p-3">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <label class="form-label" for="status">Trạng thái</label>
                <select name="status" id="status" class="form-select form-select-sm mb-2">
                    <?php $__currentLoopData = \App\Models\Contact::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if($contact->status === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="btn btn-sm btn-rose w-100"><i class="bi bi-check-lg"></i> Lưu trạng thái</button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/admin/contacts/show.blade.php ENDPATH**/ ?>