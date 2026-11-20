<?php if($paginator->hasPages()): ?>
<?php
    $current  = $paginator->currentPage();
    $last     = $paginator->lastPage();
    $window   = 2; // số trang hiện trước/sau trang hiện tại

    // Tính dải trang hiện ra quanh current
    $rangeStart = max(2, $current - $window);
    $rangeEnd   = min($last - 1, $current + $window);

    // Kiểm tra có cần dấu ... bên trái / bên phải không
    $showLeftDots  = $rangeStart > 2;
    $showRightDots = $rangeEnd < $last - 1;
?>

<nav aria-label="Phân trang">
    <ul class="pagination justify-content-center flex-wrap mb-0">

        
        <?php if($paginator->onFirstPage()): ?>
            <li class="page-item disabled">
                <span class="page-link"><i class="bi bi-chevron-left"></i></span>
            </li>
        <?php else: ?>
            <li class="page-item">
                <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="Trang trước">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        <?php endif; ?>

        
        <li class="page-item <?php echo e($current == 1 ? 'active' : ''); ?>">
            <a class="page-link" href="<?php echo e($paginator->url(1)); ?>">1</a>
        </li>

        
        <?php if($showLeftDots): ?>
            <li class="page-item disabled">
                <span class="page-link px-2">…</span>
            </li>
        <?php endif; ?>

        
        <?php if($last > 1): ?>
            <?php for($i = $rangeStart; $i <= $rangeEnd; $i++): ?>
                <li class="page-item <?php echo e($current == $i ? 'active' : ''); ?>">
                    <a class="page-link" href="<?php echo e($paginator->url($i)); ?>"><?php echo e($i); ?></a>
                </li>
            <?php endfor; ?>
        <?php endif; ?>

        
        <?php if($showRightDots): ?>
            <li class="page-item disabled">
                <span class="page-link px-2">…</span>
            </li>
        <?php endif; ?>

        
        <?php if($last > 1): ?>
            <li class="page-item <?php echo e($current == $last ? 'active' : ''); ?>">
                <a class="page-link" href="<?php echo e($paginator->url($last)); ?>"><?php echo e($last); ?></a>
            </li>
        <?php endif; ?>

        
        <?php if($paginator->hasMorePages()): ?>
            <li class="page-item">
                <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="Trang sau">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <span class="page-link"><i class="bi bi-chevron-right"></i></span>
            </li>
        <?php endif; ?>

    </ul>
</nav>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/vendor/pagination/bootstrap-5.blade.php ENDPATH**/ ?>