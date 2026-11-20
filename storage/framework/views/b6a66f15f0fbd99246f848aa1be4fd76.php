
<?php if(session('success') || session('error')): ?>
    <div class="hb-flash-wrap">
        <?php if(session('success')): ?>
            <div data-flash class="hb-flash hb-flash-success">
                <i data-icon="BsCheckCircleFill" data-size="18"></i>
                <span><?php echo e(session('success')); ?></span>
                <button type="button" data-flash-close aria-label="Đóng"><i data-icon="X" data-size="16"></i></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div data-flash class="hb-flash hb-flash-error">
                <i data-icon="AlertCircle" data-size="18"></i>
                <span><?php echo e(session('error')); ?></span>
                <button type="button" data-flash-close aria-label="Đóng"><i data-icon="X" data-size="16"></i></button>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/partials/flash.blade.php ENDPATH**/ ?>