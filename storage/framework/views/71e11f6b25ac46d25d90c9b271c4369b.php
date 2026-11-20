<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('assets/img/favicon.svg')); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/vendor/bootstrap.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/hb-blade.css')); ?>" />
    <title><?php echo $__env->yieldContent('title'); ?> - Hoàng Bảo Cosmetics</title>
</head>
<body>
    
    <div id="root">
        <div class="d-flex flex-column vh-100 overflow-hidden hb-bg-white">
            <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <main class="flex-grow-1 h-100 overflow-hidden">
                <div class="d-flex vh-100 w-100 overflow-hidden hb-bg-white">
                    <div class="hb-hidden hb-lg-block hb-lg-w-1-2 position-relative h-100 overflow-hidden hb-bg-rose-50">
                        <img alt="Beauty Banner" class="w-100 h-100 object-fit-cover" src="<?php echo e(asset('assets/img/biaLogin.jpg')); ?>">
                    </div>
                    <div class="hb-w-full hb-lg-w-1-2 d-flex align-items-center justify-content-center position-relative hb-py-6 hb-px-6 hb-sm-px-10 overflow-auto h-100">
                        <a class="position-absolute hb-top-6 hb-right-6 hb-text-gray-400 hb-hover-text-rose-600 hb-transition-colors" href="<?php echo e(route('home')); ?>" aria-label="Về trang chủ">
                            <i data-icon="X" data-size="28"></i>
                        </a>
                        <div class="w-100 hb-max-w-md hb-my-auto">
                            <?php echo $__env->yieldContent('content'); ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="<?php echo e(asset('assets/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/icons.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/hb-blade.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/auth.blade.php ENDPATH**/ ?>