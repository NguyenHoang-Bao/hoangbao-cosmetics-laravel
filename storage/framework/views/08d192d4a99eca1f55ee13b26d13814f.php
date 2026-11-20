
<?php
    $user = auth()->user();
    $navLinks = [
        ['route' => 'home',           'label' => 'Trang chủ',         'active' => request()->routeIs('home')],
        ['route' => 'orders.history', 'label' => 'Tra cứu đơn hàng',  'active' => request()->routeIs('orders.*')],
        ['route' => 'about',          'label' => 'Về chúng tôi',      'active' => request()->routeIs('about')],
        ['route' => 'contact',        'label' => 'Liên hệ',           'active' => request()->routeIs('contact')],
    ];
    $isSale     = request()->routeIs('products.index') && request()->boolean('sale');
    $isProducts = request()->routeIs('products.*') && !$isSale;
    $navClass = fn ($active) => $active
        ? 'hb-border-rose-500 hb-text-rose-500 hb-font-semibold'
        : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500';
?>
<header id="site-header" class="position-sticky top-0 hb-z-50 hb-transition-all hb-duration-300 hb-bg-white hb-shadow-sm hb-shadow-gray-100">
    <div class="hb-border-b hb-border-pink-100">
        <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
            <div class="d-flex align-items-center justify-content-between hb-py-3 hb-gap-4 hb-md-gap-6">

                <button id="nav-hamburger" type="button" class="hb-lg-hidden hb-text-rose-400 hb-hover-text-rose-600 hb-transition-colors p-1" aria-label="Menu">
                    <i data-icon="Menu" data-size="24"></i>
                </button>

                <a href="<?php echo e(route('home')); ?>" class="flex-shrink-0">
                    <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="logo" class="hb-w-28 hb-md-w-36 h-auto object-fit-contain">
                </a>

                
                <form action="<?php echo e(route('products.index')); ?>" method="GET" class="hb-hidden hb-md-flex hb-flex-1 hb-max-w-lg position-relative">
                    <input type="text" name="q" value="<?php echo e(request()->routeIs('products.index') ? request('q') : ''); ?>" placeholder="Tìm kiếm sản phẩm, thương hiệu..." class="w-100 hb-border hb-border-gray-300 hb-bg-white hb-rounded-md py-2 ps-3 pe-5 hb-text-sm hb-text-gray-800 hb-placeholder-gray-400 hb-focus-outline-none hb-focus-border-rose-500 hb-transition-all">
                    <button type="submit" class="position-absolute hb-right-1 hb-top-1-2 hb--translate-y-1-2 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-rounded-md hb-w-8 hb-h-8 d-flex align-items-center justify-content-center hb-transition-colors hb-shadow-sm" aria-label="Tìm kiếm">
                        <i data-icon="Search" data-size="16"></i>
                    </button>
                </form>

                <div class="d-flex align-items-center hb-gap-3 hb-md-gap-4">
                    <?php if(auth()->guard()->check()): ?>
                        <div class="position-relative hb-group hb-hidden hb-lg-block hb-z-50">
                            <a href="<?php echo e($user->isCustomer() ? route('profile') : $user->homeRoute()); ?>" class="d-flex align-items-center gap-2 hb-text-sm fw-semibold hb-text-gray-700 hb-hover-text-rose-600 hb-transition-colors">
                                <div class="hb-w-8 hb-h-8 hb-rounded-md hb-bg-rose-50 hb-border hb-border-rose-200 d-flex align-items-center justify-content-center hb-text-rose-500">
                                    <i data-icon="User" data-size="16"></i>
                                </div>
                                <span class="text-truncate hb-max-w-100px hb-hidden hb-xl-block"><?php echo e($user->name); ?></span>
                            </a>
                            <div class="position-absolute hb-hidden hb-group-hover-block top-100 end-0 pt-2 hb-w-48 hb-z-50">
                                <div class="hb-bg-white hb-border hb-border-gray-200 hb-rounded-lg hb-shadow-md overflow-hidden">
                                    <div class="hb-px-4 hb-py-3 hb-bg-rose-50-50 hb-border-b hb-border-gray-100">
                                        <p class="hb-text-xs hb-text-gray-500 mb-0">Xin chào,</p>
                                        <p class="hb-text-sm fw-bold hb-text-gray-900 text-truncate mb-0"><?php echo e($user->name); ?></p>
                                    </div>
                                    <ul class="hb-p-1_5 hb-space-y-0_5 hb-text-sm list-unstyled mb-0">
                                        <?php if($user->isCustomer()): ?>
                                            <li><a href="<?php echo e(route('profile')); ?>" class="d-block hb-px-3 hb-py-2 hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600 hb-rounded-md hb-transition-colors">Tài khoản của tôi</a></li>
                                            <li><a href="<?php echo e(route('orders.history')); ?>" class="d-block hb-px-3 hb-py-2 hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600 hb-rounded-md hb-transition-colors">Đơn hàng của tôi</a></li>
                                        <?php endif; ?>
                                        <?php if($user->isStaff() || $user->isAdmin()): ?>
                                            <li><a href="<?php echo e(route('staff.dashboard')); ?>" class="d-block hb-px-3 hb-py-2 text-danger fw-bold hb-hover-bg-rose-50 hb-rounded-md hb-transition-colors">Khu vực Nhân viên</a></li>
                                        <?php endif; ?>
                                        <?php if($user->isAdmin() && Route::has('admin.dashboard')): ?>
                                            <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="d-block hb-px-3 hb-py-2 text-danger fw-bold hb-hover-bg-rose-50 hb-rounded-md hb-transition-colors">Trang Quản Trị (Admin)</a></li>
                                        <?php endif; ?>
                                        <li class="hb-border-t hb-border-gray-100 pt-1">
                                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="w-100 text-start hb-px-3 hb-py-2 hb-text-red-500 hb-hover-bg-red-50 hb-rounded-md hb-transition-colors d-flex align-items-center gap-2">
                                                    <i data-icon="LogOut" data-size="14"></i> Đăng xuất
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="hb-hidden hb-lg-flex align-items-center hb-gap-3 hb-text-sm fw-semibold">
                            <a href="<?php echo e(route('login')); ?>" class="hb-text-gray-700 hb-hover-text-rose-600 hb-transition-colors px-1">ĐĂNG NHẬP</a>
                            <span class="hb-text-gray-300">|</span>
                            <a href="<?php echo e(route('register')); ?>" class="hb-bg-rose-500 hb-hover-bg-rose-600 text-white px-3 py-2 hb-rounded-md hb-text-xs hb-font-semibold hb-tracking-wide hb-transition-colors hb-shadow-sm">ĐĂNG KÝ</a>
                        </div>
                    <?php endif; ?>

                    <a href="<?php echo e(route('cart.index')); ?>" class="position-relative hb-text-rose-400 hb-hover-text-rose-600 hb-transition-colors p-1" aria-label="Giỏ hàng">
                        <i data-icon="ShoppingBag" data-size="22"></i>
                        <?php if($cartCount > 0): ?>
                            <span class="position-absolute hb--top-1 hb--right-1 hb-bg-rose-400 text-white hb-text-10px hb-font-bold rounded-pill hb-h-4 hb-w-4 d-flex align-items-center justify-content-center hb-shadow-sm">
                                <?php echo e($cartCount > 99 ? '99+' : $cartCount); ?>

                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>

            <div class="hb-md-hidden hb-pb-3">
                <form action="<?php echo e(route('products.index')); ?>" method="GET" class="position-relative w-100">
                    <input type="text" name="q" value="<?php echo e(request()->routeIs('products.index') ? request('q') : ''); ?>" placeholder="Tìm kiếm sản phẩm..." class="w-100 hb-border hb-border-gray-200 hb-bg-white hb-rounded-md hb-py-2 hb-pl-4 hb-pr-10 hb-text-sm hb-text-gray-700 hb-placeholder-gray-300 hb-focus-outline-none hb-focus-border-pink-400">
                    <button type="submit" class="position-absolute hb-right-1 hb-top-1-2 hb--translate-y-1-2 hb-bg-pink-500 text-white hb-rounded-md hb-w-7 hb-h-7 d-flex align-items-center justify-content-center" aria-label="Tìm kiếm">
                        <i data-icon="Search" data-size="14"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <nav class="hb-hidden hb-lg-block hb-bg-white hb-border-b hb-border-gray-100">
        <div class="hb-container mx-auto hb-px-8">
            <ul class="d-flex align-items-center justify-content-center hb-gap-8 hb-text-sm fw-semibold hb-text-gray-700 list-unstyled mb-0 text-uppercase">
                <li>
                    <a href="<?php echo e(route('home')); ?>" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors <?php echo e($navClass(request()->routeIs('home'))); ?>">Trang chủ</a>
                </li>
                <li>
                    <a href="<?php echo e(route('products.index', ['sale' => 1])); ?>" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors hb-text-rose-500 hb-font-bold <?php echo e($isSale ? 'hb-border-rose-500' : 'hb-border-transparent hb-hover-text-rose-600'); ?>">Đang sale</a>
                </li>
                <li class="position-relative hb-group hb-py-3_5">
                    <a href="<?php echo e(route('products.index')); ?>" class="d-flex align-items-center gap-1 hb-border-b-2 hb-transition-colors <?php echo e($isProducts ? 'hb-border-rose-500 hb-text-rose-500 hb-font-bold' : 'hb-border-transparent hb-text-gray-700 hb-hover-text-rose-500'); ?>">
                        <span>Danh mục sản phẩm</span>
                        <i data-icon="ChevronDown" data-size="14" class="hb-group-hover-rotate-180 hb-transition-transform hb-duration-150"></i>
                    </a>

                    
                    <div class="position-absolute top-100 start-0 hb-nav-mega hb-bg-white hb-border hb-border-gray-200 hb-rounded-md hb-shadow-lg hb-py-1_5 hb-opacity-0 hb-invisible hb-group-hover-opacity-100 hb-group-hover-visible hb-transition-all hb-duration-150 hb-z-50 hb-normal-case">
                        <div class="position-absolute hb--top-3 hb-left-0 hb-right-0 hb-h-3 bg-transparent"></div>
                        <div class="hb-nav-mega-grid">
                            <?php $__currentLoopData = $navCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>" class="d-block px-3 py-2 hb-text-sm hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600 hb-transition-colors fw-normal">
                                    <?php echo e($cat->name); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="hb-border-t hb-border-gray-100 hb-my-1"></div>
                        <a href="<?php echo e(route('products.index')); ?>" class="d-block px-3 py-2 hb-text-sm fw-semibold hb-text-rose-500 hb-hover-bg-rose-50 hb-transition-colors">
                            Tất cả sản phẩm
                        </a>
                    </div>
                </li>
                <?php $__currentLoopData = array_slice($navLinks, 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route($link['route'])); ?>" class="d-block hb-py-3_5 hb-border-b-2 hb-transition-colors <?php echo e($navClass($link['active'])); ?>"><?php echo e($link['label']); ?></a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </nav>
</header>


<div id="mobile-menu" class="hb-lg-hidden">
    <div id="mobile-backdrop" class="position-fixed hb-inset-0 hb-bg-black-50 hb-backdrop-blur-xs hb-z-9998 hb-transition-opacity hb-duration-300 hb-opacity-0 hb-pointer-events-none" aria-hidden="true"></div>

    <div id="mobile-drawer" class="position-fixed hb-inset-y-0 hb-left-0 hb-w-80 hb-max-w-85vw hb-bg-white hb-z-9999 overflow-y-auto hb-shadow-2xl hb-transition-transform hb-duration-300 hb-ease-in-out hb--translate-x-full">
        <div class="d-flex align-items-center justify-content-between hb-px-5 hb-py-4 hb-bg-gradient-to-r hb-from-rose-500 hb-to-rose-600 text-white">
            <a href="<?php echo e(route('home')); ?>" class="d-block">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="logo" class="hb-w-28 h-auto object-fit-contain hb-brightness-0 hb-invert">
            </a>
            <button type="button" data-close-menu class="p-1 rounded-pill text-white hb-hover-bg-white-20 hb-transition-colors hb-cursor-pointer" aria-label="Đóng menu">
                <i data-icon="X" data-size="22"></i>
            </button>
        </div>

        <div class="hb-p-4 hb-space-y-1 hb-pb-24">
            <?php $mClass = fn ($a) => $a ? 'hb-bg-rose-50 hb-text-rose-600 fw-bold' : 'hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600'; ?>

            <a href="<?php echo e(route('home')); ?>" class="d-flex align-items-center hb-py-2_5 hb-px-3_5 hb-rounded-md hb-text-sm fw-semibold hb-transition-colors <?php echo e($mClass(request()->routeIs('home'))); ?>">Trang chủ</a>

            <div class="hb-rounded-md overflow-hidden">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="<?php echo e(route('products.index')); ?>" class="hb-flex-1 hb-py-2_5 hb-px-3_5 hb-rounded-md hb-text-sm fw-semibold hb-transition-colors <?php echo e($mClass($isProducts)); ?>">Danh mục sản phẩm</a>
                    <button type="button" data-accordion="m-products" class="hb-p-2_5 hb-text-gray-500 hb-hover-text-rose-600 hb-cursor-pointer" aria-label="Mở danh mục sản phẩm">
                        <i data-icon="ChevronDown" data-size="16" class="hb-transition-transform hb-duration-300"></i>
                    </button>
                </div>
                <div data-accordion-body="m-products" class="overflow-hidden hb-transition-all hb-duration-300 hb-max-h-0">
                    <div class="hb-pl-4 hb-pr-2 hb-py-2_5 hb-space-y-1 hb-bg-gray-50 hb-rounded-lg hb-text-xs hb-mt-1 hb-border hb-border-gray-100">
                        <?php $__currentLoopData = $navCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>" class="d-block py-1 hb-text-gray-600 hb-hover-text-rose-600"><?php echo e($cat->name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="pt-2 hb-border-t hb-border-gray-200">
                            <a href="<?php echo e(route('products.index')); ?>" class="d-block fw-semibold hb-text-rose-600 hb-hover-underline">Xem tất cả sản phẩm →</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php $__currentLoopData = array_slice($navLinks, 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($link['route'])); ?>" class="d-flex align-items-center hb-py-2_5 hb-px-3_5 hb-rounded-md hb-text-sm fw-semibold hb-transition-colors <?php echo e($mClass($link['active'])); ?>"><?php echo e($link['label']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <a href="<?php echo e(route('products.index', ['sale' => 1])); ?>" class="d-flex align-items-center hb-py-2_5 hb-px-3_5 hb-rounded-md hb-text-sm fw-bold hb-text-rose-600 hb-bg-rose-50 hb-hover-bg-rose-100 hb-transition-colors">Đang sale</a>

            <div class="hb-border-t hb-border-gray-100 pt-3 hb-mt-3">
                <?php if(auth()->guard()->check()): ?>
                    <div class="d-flex align-items-center hb-gap-3 hb-py-2_5 hb-px-3_5 hb-bg-rose-50-70 hb-border hb-border-rose-100 hb-rounded-md hb-mb-2">
                        <div class="hb-w-8 hb-h-8 hb-rounded-md hb-bg-rose-100 d-flex align-items-center justify-content-center hb-text-rose-600">
                            <i data-icon="User" data-size="16"></i>
                        </div>
                        <div>
                            <p class="hb-text-xs hb-text-gray-500 mb-0">Xin chào,</p>
                            <p class="fw-bold hb-text-gray-800 hb-text-sm mb-0"><?php echo e($user->name); ?></p>
                        </div>
                    </div>
                    <?php if($user->isCustomer()): ?>
                        <a href="<?php echo e(route('profile')); ?>" class="d-flex align-items-center hb-py-2_5 hb-px-3_5 hb-rounded-md hb-text-gray-700 hb-hover-bg-rose-50 hb-hover-text-rose-600 hb-transition-colors hb-text-sm">Tài khoản của tôi</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('staff.dashboard')); ?>" class="d-flex align-items-center hb-py-2_5 hb-px-3_5 hb-rounded-md text-danger fw-bold hb-hover-bg-rose-50 hb-transition-colors hb-text-sm">Khu vực Nhân viên</a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-100 text-start d-flex align-items-center hb-gap-2_5 hb-py-2_5 hb-px-3_5 hb-text-red-500 hb-hover-bg-red-50 hb-rounded-md hb-transition-colors hb-text-sm hb-cursor-pointer">
                            <i data-icon="LogOut" data-size="16"></i> Đăng xuất
                        </button>
                    </form>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 px-1">
                        <a href="<?php echo e(route('login')); ?>" class="text-center hb-py-2_5 hb-rounded-md hb-border hb-border-rose-300 hb-text-rose-600 hb-font-semibold hb-hover-bg-rose-50 hb-transition-colors hb-text-sm">ĐĂNG NHẬP</a>
                        <a href="<?php echo e(route('register')); ?>" class="text-center hb-py-2_5 hb-rounded-md hb-bg-rose-500 text-white hb-font-semibold hb-hover-bg-rose-600 hb-transition-colors hb-text-sm hb-shadow-xs">ĐĂNG KÝ</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/partials/header.blade.php ENDPATH**/ ?>