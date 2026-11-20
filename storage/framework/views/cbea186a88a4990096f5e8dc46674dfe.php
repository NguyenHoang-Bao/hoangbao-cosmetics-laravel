
<footer id="site-footer" class="hb-bg-pink-50 hb-text-gray-800 hb-border-t hb-border-pink-200">
    <div class="hb-container mx-auto hb-px-6 hb-py-10 hb-lg-py-14">

        <div class="d-grid hb-grid-cols-1 hb-md-grid-cols-2 hb-lg-grid-cols-12 hb-gap-8">

            <div class="hb-lg-col-span-2 d-flex hb-justify-center hb-lg-justify-start align-items-start">
                <a href="<?php echo e(route('home')); ?>">
                    <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="Hoàng Bảo Cosmetics" class="hb-w-32 h-auto object-fit-contain">
                </a>
            </div>

            <div class="hb-lg-col-span-3">
                <h5 class="hb-font-bold hb-text-gray-900 text-uppercase hb-tracking-wider hb-mb-4">HOÀNG BẢO COSMETICS</h5>
                <div class="hb-space-y-4 hb-text-sm hb-text-gray-600 hb-mb-6">
                    <p class="d-flex align-items-start gap-2">
                        <i data-icon="BsGeoAlt" class="hb-text-pink-500 hb-mt-1 flex-shrink-0"></i>
                        <span>Chi nhánh Tân Phú: 140 Lê Trọng Tấn, Tây Thạnh, Tân Phú, TP.Hồ Chí Minh</span>
                    </p>
                </div>
                <div class="d-flex align-items-center hb-gap-3 hb-text-pink-500">
                    <?php $__currentLoopData = ['BsFacebook', 'BsInstagram', 'BsTiktok', 'BsYoutube']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="#" class="hb-hover-text-pink-700 hb-transition-colors hb-bg-white p-2 hb-rounded-md hb-border hb-border-gray-200 hb-shadow-sm"><i data-icon="<?php echo e($ic); ?>" data-size="16"></i></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="hb-lg-col-span-2">
                <h5 class="hb-font-bold hb-text-gray-900 text-uppercase hb-tracking-wider hb-mb-4">Chăm sóc khách hàng</h5>
                <ul class="hb-space-y-3 hb-text-sm hb-text-gray-600 list-unstyled">
                    <li><button type="button" data-policy="return" class="hb-hover-text-pink-600 hb-transition-colors text-start">Chính sách đổi trả</button></li>
                    <li><button type="button" data-policy="warranty" class="hb-hover-text-pink-600 hb-transition-colors text-start">Chính sách bảo hành</button></li>
                    <li><button type="button" data-policy="privacy" class="hb-hover-text-pink-600 hb-transition-colors text-start">Chính sách bảo mật</button></li>
                    <li><button type="button" data-policy="shipping" class="hb-hover-text-pink-600 hb-transition-colors text-start">Chính sách giao hàng</button></li>
                    <li><a href="<?php echo e(route('products.index')); ?>" class="hb-hover-text-pink-600 hb-transition-colors text-start">Hướng dẫn mua hàng</a></li>
                </ul>
            </div>

            <div class="hb-lg-col-span-3">
                <div class="hb-mb-6">
                    <h5 class="hb-font-bold hb-text-gray-900 text-uppercase hb-tracking-wider hb-mb-3">Giờ mở cửa</h5>
                    <p class="hb-text-sm hb-text-gray-600 hb-leading-relaxed">
                        Từ 9:00 - 22:00 tất cả các ngày trong tuần (bao gồm cả các ngày lễ, ngày Tết).
                    </p>
                </div>
                <div>
                    <h5 class="hb-font-bold hb-text-gray-900 text-uppercase hb-tracking-wider hb-mb-3">Góp ý - Khiếu nại</h5>
                    <p class="d-flex align-items-center gap-2 hb-text-sm hb-text-gray-600 hb-mb-2">
                        <i data-icon="BsTelephone" class="hb-text-pink-500"></i>
                        <strong>0359 490 221</strong>
                    </p>
                    <p class="d-flex align-items-center gap-2 hb-text-sm hb-text-gray-600 hb-mb-4">
                        <i data-icon="BsEnvelope" class="hb-text-pink-500"></i>
                        hbao4142@gmail.com
                    </p>
                    <a href="<?php echo e(route('contact')); ?>" class="hb-text-pink-600 hb-hover-text-pink-700 hb-text-sm fw-semibold d-flex align-items-center gap-1">
                        <i data-icon="BsGeoAlt"></i> HỆ THỐNG CỬA HÀNG
                    </a>
                </div>
            </div>

            <div class="hb-lg-col-span-2">
                <h5 class="hb-font-bold hb-text-gray-900 text-uppercase hb-tracking-wider hb-mb-4">Về Hoàng Bảo Cosmetics</h5>
                <ul class="hb-space-y-3 hb-text-sm hb-text-gray-600 list-unstyled">
                    <li><a href="<?php echo e(route('about')); ?>" class="hb-hover-text-pink-600 hb-transition-colors">Về chúng tôi</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hb-hover-text-pink-600 hb-transition-colors">Liên hệ góp ý</a></li>
                    <li><a href="<?php echo e(route('orders.history')); ?>" class="hb-hover-text-pink-600 hb-transition-colors">Tra cứu đơn hàng</a></li>
                    <li><a href="#" class="hb-hover-text-pink-600 hb-transition-colors">Tuyển dụng</a></li>
                </ul>
            </div>

        </div>

        <div class="hb-mt-12 hb-pt-8 hb-border-t hb-border-pink-200 d-flex hb-flex-col hb-md-flex-row hb-items-start hb-md-items-center justify-content-between gap-4">
            <div class="hb-text-sm hb-text-gray-600 hb-max-w-2xl">
                <p class="fw-bold hb-text-gray-900 hb-mb-1">Thiên đường Mỹ phẩm Chính hãng giá tốt. Với hơn 100+ Thương hiệu đồng hành. Là chuỗi cửa hàng uy tín hàng đầu của các bạn trẻ tại TP.HCM.</p>
                <p class="hb-mb-1">Công ty TNHH Hoàng Bảo Cosmetics - Giấy phép kinh doanh số 0123456789, cấp ngày 01/01/2026 bởi Sở Kế Hoạch và Đầu Tư TP.HCM.</p>
                <p>© <?php echo e(date('Y')); ?> Hoàng Bảo Cosmetics. All rights reserved.</p>
            </div>

            <div class="d-flex flex-column align-items-start gap-3">
                <div>
                    <span class="hb-text-pink-600 hb-hover-text-pink-700 hb-text-sm fw-semibold d-flex align-items-center gap-1">PHƯƠNG THỨC THANH TOÁN</span>
                </div>
                <div class="d-flex flex-wrap align-items-center hb-gap-3">
                    <div class="hb-bg-white hb-border hb-border-gray-200 hb-px-2_5 hb-py-1 hb-rounded-md hb-shadow-sm d-flex align-items-center justify-content-center hb-h-8 hb-hover-border-a50064 hb-transition-colors hb-cursor-default" title="Thanh toán qua Ví MoMo">
                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-MoMo-Square.png" alt="Ví MoMo" class="hb-h-5 w-auto object-fit-contain">
                    </div>
                    <div class="hb-bg-white hb-border hb-border-gray-200 hb-px-2_5 hb-py-1 hb-rounded-md hb-shadow-sm d-flex align-items-center justify-content-center hb-h-8 hb-hover-border-green-600 hb-transition-colors hb-cursor-default" title="Chuyển khoản Vietcombank">
                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/02/Logo-Vietcombank.png" alt="Vietcombank" class="hb-h-4 w-auto object-fit-contain">
                    </div>
                    <div class="hb-bg-white hb-border hb-border-gray-200 hb-px-2_5 hb-py-1 hb-rounded-md hb-shadow-sm d-flex align-items-center justify-content-center hb-h-8 hb-hover-border-blue-600 hb-transition-colors hb-cursor-default" title="Chuyển khoản MB Bank">
                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/02/Logo-MB-Bank-MBB.png" alt="MB Bank" class="hb-h-5 w-auto object-fit-contain">
                    </div>
                    <div class="hb-bg-white hb-border hb-border-gray-200 hb-px-3 hb-py-1 hb-rounded-md hb-shadow-sm d-flex align-items-center justify-content-center hb-h-8 hb-gap-1_5 hb-hover-border-gray-400 hb-transition-colors hb-cursor-default" title="Thanh toán khi nhận hàng">
                        <i data-icon="BsTruck" class="hb-text-gray-700 hb-text-sm"></i>
                        <span class="hb-text-11px hb-font-extrabold hb-text-gray-700 hb-tracking-wide text-uppercase hb-mt-0_5">COD</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</footer>
<?php /**PATH C:\laragon\www\hoangbao-cosmetics-laravel\resources\views/layouts/partials/footer.blade.php ENDPATH**/ ?>