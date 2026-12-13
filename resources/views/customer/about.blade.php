@extends('layouts.app')

@section('title', 'Về chúng tôi')

@section('content')
<main class="hb-bg-gray-50 hb-text-gray-900">
  <!-- ====== HERO ====== -->
  <section class="position-relative d-flex align-items-center justify-content-center text-center w-100 hb-min-h-300px hb-h-40vh overflow-hidden">
    <div class="position-absolute hb-inset-0 hb-bg-center hb-bg-cover hb-bg-no-repeat" style="background-image: url('{{ asset('assets/img/about-hero.jpg') }}?v=2');"></div>
    <div class="position-absolute hb-inset-0 hb-bg-black-60 z-1"></div>
    <div class="position-relative hb-z-10 hb-container mx-auto px-3">
      <span class="d-inline-block hb-text-xs hb-sm-text-sm hb-font-bold text-uppercase hb-tracking-4px hb-text-rose-300 hb-mb-3">Shop Cosmetics</span>
      <h1 class="hb-text-4xl hb-md-text-5xl hb-lg-text-6xl hb-font-extrabold text-uppercase hb-mb-4 text-white hb-tracking-2px">Về Chúng Tôi</h1>
      <p class="hb-text-lg hb-md-text-xl hb-text-gray-200 hb-tracking-1px hb-opacity-90 hb-font-light hb-max-w-2xl mx-auto">Nâng niu vẻ đẹp thuần khiết — Đồng hành cùng làn da Việt mỗi ngày</p>
    </div>
  </section>

  <!-- ====== CÂU CHUYỆN & TẦM NHÌN ====== -->
  <section class="hb-py-16 hb-md-py-24">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">

      <!-- Khối 1: Câu chuyện thương hiệu -->
      <div class="d-flex hb-flex-col hb-md-flex-row align-items-center hb-gap-10 hb-md-gap-16 hb-mb-20">
        <div class="hb-md-w-1-2 hb-w-full overflow-hidden hb-rounded-2xl hb-shadow-xl hb-group bg-black">
          <video autoplay loop muted playsinline preload="metadata" class="w-100 d-block object-fit-cover" style="aspect-ratio: 4 / 3;" poster="{{ asset('assets/img/about-story.jpg') }}?v=2">
            <source src="{{ asset('assets/video/About/video4.mp4') }}?v=2" type="video/mp4">
          </video>
        </div>
        <div class="hb-md-w-1-2 hb-md-pl-6">
          <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-3">Câu chuyện thương hiệu</span>
          <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-mb-6 hb-text-gray-900 text-uppercase hb-tracking-wide">Câu Chuyện Của <br class="hb-hidden hb-md-block">Shop Cosmetics</h2>
          <div class="hb-w-16 hb-h-1 hb-bg-rose-500 rounded-pill hb-mb-6"></div>
          <p class="hb-text-gray-600 hb-leading-loose hb-mb-5 hb-text-lg">Khởi nguồn từ mong muốn giúp phái đẹp Việt dễ dàng tiếp cận những dòng mỹ phẩm chính hãng, lành tính và minh bạch nguồn gốc, <strong class="hb-text-gray-900">Shop Cosmetics</strong> ra đời như một người bạn đồng hành tin cậy trên hành trình nuôi dưỡng làn da khỏe đẹp mỗi ngày.</p>
          <p class="hb-text-gray-600 hb-leading-loose hb-text-lg">Với chúng tôi, làm đẹp không phải là chạy theo những trào lưu nhất thời, mà là sự thấu hiểu làn da — từ khâu tuyển chọn khắt khe các thương hiệu dược mỹ phẩm uy tín đến việc lắng nghe và gợi ý chu trình dưỡng da phù hợp riêng cho từng khách hàng.</p>
        </div>
      </div>

      <!-- Khối 2: Tầm nhìn & Sứ mệnh -->
      <div class="d-flex hb-flex-col-reverse hb-md-flex-row align-items-center hb-gap-10 hb-md-gap-16">
        <div class="hb-md-w-1-2 hb-md-pr-6 hb-mt-10 hb-md-mt-0">
          <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-3">Tầm nhìn &amp; Sứ mệnh</span>
          <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-mb-6 hb-text-gray-900 text-uppercase hb-tracking-wide">Chuẩn Mực Chăm Sóc <br class="hb-hidden hb-md-block">Vẻ Đẹp Tự Nhiên</h2>
          <div class="hb-w-16 hb-h-1 hb-bg-rose-500 rounded-pill hb-mb-6"></div>
          <p class="hb-text-gray-600 hb-leading-loose hb-mb-5 hb-text-lg">Hướng tới vẻ đẹp rạng rỡ và bền vững từ bên trong, <strong class="hb-text-gray-900">Shop Cosmetics</strong> kết nối những công thức da liễu hiện đại cùng chiết xuất thiên nhiên dịu nhẹ — an toàn cho cả làn da nhạy cảm nhất.</p>
          <p class="hb-text-gray-600 hb-leading-loose hb-text-lg">Mỗi đơn hàng gửi đi đều trọn vẹn cam kết <strong class="hb-text-gray-900">100% chính hãng</strong>, tem phụ rõ ràng, đóng gói chống sốc cẩn trọng cùng đội ngũ tư vấn tận tâm, để trải nghiệm làm đẹp của bạn luôn nhẹ nhàng và an tâm tuyệt đối.</p>
        </div>
        <div class="hb-md-w-1-2 hb-w-full overflow-hidden hb-rounded-2xl hb-shadow-xl hb-group bg-black">
          <video autoplay loop muted playsinline preload="metadata" class="w-100 d-block object-fit-cover" style="aspect-ratio: 4 / 3;" poster="{{ asset('assets/img/about-hero.jpg') }}?v=2">
            <source src="{{ asset('assets/video/About/video5.mp4') }}?v=2" type="video/mp4">
          </video>
        </div>
      </div>

    </div>
  </section>

  <!-- ====== GIÁ TRỊ CỐT LÕI ====== -->
  <section class="hb-py-20 hb-bg-white hb-border-t hb-border-gray-100">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
      <div class="text-center hb-mb-12">
        <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-2">Triết lý của chúng tôi</span>
        <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-text-gray-900 text-uppercase hb-tracking-wider">Giá Trị Cốt Lõi</h2>
        <div class="hb-mx-auto hb-bg-rose-500 rounded-pill hb-mt-5 hb-w-20 hb-h-1"></div>
      </div>

      <div class="hb-max-w-3xl mx-auto text-center position-relative hb-px-8 hb-mb-14">
        <span class="position-absolute top-0 start-0 hb-text-8xl hb-text-rose-200 opacity-75 hb-transform hb--translate-x-4 hb--translate-y-6">“</span>
        <p class="position-relative hb-text-xl hb-md-text-2xl hb-text-gray-600 hb-leading-relaxed fst-italic">
          Tại Shop Cosmetics, mỗi sản phẩm trao đến tay bạn không chỉ là một món mỹ phẩm, mà là một lời hứa về sự an tâm. Chúng tôi đặt
          <span class="fw-semibold hb-text-rose-600 hb-mx-1_5">Chính Hãng</span> làm nền tảng, chọn
          <span class="fw-semibold hb-text-rose-600 hb-mx-1_5">Lành Tính</span> làm chuẩn mực cho từng làn da, và giữ trọn sự
          <span class="fw-semibold hb-text-rose-600 hb-mx-1_5">Tận Tâm</span> trong từng tư vấn — để bạn tự tin tỏa sáng theo cách tự nhiên nhất của riêng mình.
        </p>
        <span class="position-absolute bottom-0 end-0 hb-text-8xl hb-text-rose-200 opacity-75 hb-transform hb-translate-x-4 hb-translate-y-6">”</span>
      </div>

      <!-- 3 Cam kết nổi bật -->
      <div class="row g-4 hb-mb-12">
        <div class="col-12 col-md-4">
          <div class="h-100 p-4 hb-rounded-2xl hb-bg-pink-50 hb-border hb-border-rose-100 text-center">
            <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-2">01 / Chính Hãng</span>
            <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-2">100% Minh Bạch Nguồn Gốc</h3>
            <p class="hb-text-sm hb-text-gray-600 hb-leading-relaxed mb-0">Phân phối trực tiếp từ các thương hiệu dược mỹ phẩm uy tín như CeraVe, Cetaphil, La Roche-Posay, Cocoon, Innisfree, Laneige.</p>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="h-100 p-4 hb-rounded-2xl hb-bg-pink-50 hb-border hb-border-rose-100 text-center">
            <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-2">02 / Lành Tính</span>
            <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-2">An Toàn Cho Mọi Làn Da</h3>
            <p class="hb-text-sm hb-text-gray-600 hb-leading-relaxed mb-0">Ưu tiên bảng thành phần dịu nhẹ, rõ ràng công dụng, hỗ trợ chọn lọc routine chuẩn khoa học cho da dầu mụn, da khô và da nhạy cảm.</p>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="h-100 p-4 hb-rounded-2xl hb-bg-pink-50 hb-border hb-border-rose-100 text-center">
            <span class="d-inline-block hb-text-xs hb-font-bold text-uppercase hb-tracking-widest hb-text-rose-500 hb-mb-2">03 / Tận Tâm</span>
            <h3 class="hb-text-lg fw-bold hb-text-gray-900 hb-mb-2">Đồng Hành Sau Mua Hàng</h3>
            <p class="hb-text-sm hb-text-gray-600 hb-leading-relaxed mb-0">Đóng gói chống sốc nhiều lớp, giao hàng nhanh toàn quốc, hỗ trợ đổi trả trong 7 ngày và luôn sẵn sàng giải đáp mọi thắc mắc về da.</p>
          </div>
        </div>
      </div>

      <!-- Nút hành động -->
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="{{ route('products.index') }}" class="hb-btn hb-btn-primary rounded-pill px-4">Khám phá sản phẩm</a>
        <a href="{{ route('contact') }}" class="hb-btn hb-btn-outline rounded-pill px-4">Liên hệ tư vấn da</a>
      </div>
    </div>
  </section>
</main>
@endsection
