<?php $__env->startSection('title', 'Đăng nhập'); ?>

<?php $__env->startSection('content'); ?>
    <h2 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-text-gray-900 text-uppercase hb-mb-4">Đăng Nhập</h2>

    
    <div class="hb-p-4 hb-bg-rose-50-60 hb-border hb-border-rose-200 hb-rounded-2xl hb-mb-6">
        <div class="d-flex align-items-center justify-content-between hb-mb-2">
            <span class="hb-text-xs fw-bold text-rose-600 text-uppercase d-flex align-items-center hb-gap-1_5">
                <i data-icon="Sparkles" data-size="14"></i>
                <span>Tài khoản mẫu thử nghiệm (3 Roles) – MK: 123456</span>
            </span>
        </div>
        <?php
            $demoAccounts = [
                ['Khách hàng (Customer)', 'khach_an',       'btn-outline-danger', 'Vào Trang chủ'],
                ['Nhân viên (Staff)',     'kho_hoangbao',   'btn-outline-dark',   'Vào khu vực Staff'],
                ['Quản trị viên (Admin)', 'hoangbao_admin', 'btn-dark',           'Vào khu vực Admin'],
            ];
        ?>
        <?php $__currentLoopData = $demoAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$roleLabel, $demoUser, $btn, $goto]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="p-2 bg-white border rounded-3 <?php echo e($loop->last ? '' : 'mb-2'); ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="hb-text-xs text-dark"><?php echo e($loop->iteration); ?>. <?php echo e($roleLabel); ?>:</strong>
                    <button type="button" data-fill-login="<?php echo e($demoUser); ?>" class="hb-text-xs fw-bold text-rose-600 bg-transparent border-0 p-0 text-decoration-underline hb-cursor-pointer">Điền</button>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <code class="hb-text-xs"><?php echo e($demoUser); ?></code>
                    <button type="button" data-fill-login="<?php echo e($demoUser); ?>" data-submit class="py-1 btn btn-sm <?php echo e($btn); ?> rounded-2 hb-text-xs fw-semibold">Đăng nhập – <?php echo e($goto); ?></button>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form action="<?php echo e(route('login.submit')); ?>" method="POST" class="hb-space-y-6" novalidate>
        <?php echo csrf_field(); ?>
        <?php if($errors->any()): ?>
            <div class="hb-form-errors">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>• <?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <div class="position-relative">
            <input id="login-input" name="login" value="<?php echo e(old('login')); ?>" class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors" placeholder="Tên đăng nhập / Email / Số điện thoại" required type="text" autofocus>
            <label for="login-input" class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">Tên đăng nhập / Email / Số điện thoại</label>
        </div>
        <div class="position-relative">
            <input id="login-password" name="password" class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors" placeholder="Mật khẩu" required type="password">
            <label for="login-password" class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">Mật khẩu</label>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            <label class="d-flex align-items-center gap-2 hb-text-sm hb-text-gray-600 hb-cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="hb-accent-rose-600"> Ghi nhớ đăng nhập
            </label>
            <a class="hb-text-sm hb-text-gray-500 hb-hover-text-rose-600 hb-transition-colors" href="<?php echo e(route('contact')); ?>">Quên mật khẩu?</a>
        </div>
        <button type="submit" class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-3 text-uppercase hb-tracking-wider hb-transition-colors hb-cursor-pointer d-flex align-items-center justify-content-center gap-2 border-0">Đăng Nhập</button>
        <div class="text-center hb-mt-6 hb-text-sm hb-text-gray-500">Chưa có tài khoản? <a class="hb-text-rose-500 fw-semibold hb-hover-text-rose-700 hb-transition-colors hb-ml-1" href="<?php echo e(route('register')); ?>">Đăng ký ngay</a></div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>