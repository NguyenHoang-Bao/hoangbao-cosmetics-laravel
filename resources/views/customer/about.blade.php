@extends('layouts.app')

@section('title', 'Về chúng tôi')

@section('content')
<main class="hb-bg-gray-50 hb-text-gray-900">
  <!-- ====== HERO ====== -->
  <section class="position-relative d-flex align-items-center justify-content-center text-center w-100 hb-min-h-300px hb-h-40vh overflow-hidden">
    <div class="position-absolute hb-inset-0 hb-bg-center hb-bg-cover hb-bg-no-repeat" style="background-image: url('{{ asset('assets/img/about-hero.jpg') }}');"></div>
    <div class="position-absolute hb-inset-0 hb-bg-black-60 z-1"></div>
    <div class="position-relative hb-z-10 hb-container mx-auto px-3">
      <h1 class="hb-text-4xl hb-md-text-5xl hb-lg-text-6xl hb-font-extrabold text-uppercase hb-mb-4 text-white hb-tracking-2px">Về Chúng Tôi</h1>
      <p class="hb-text-lg hb-md-text-xl hb-text-gray-200 hb-tracking-1px hb-opacity-90 hb-font-light">Định hình phong cách đường phố Việt</p>
    </div>
  </section>
  <section class="hb-py-16 hb-md-py-24">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
      <div class="d-flex hb-flex-col hb-md-flex-row align-items-center hb-gap-10 hb-md-gap-16 hb-mb-20">
        <div class="hb-md-w-1-2 hb-w-full overflow-hidden hb-rounded-2xl hb-shadow-xl hb-group">
          <video autoplay loop muted playsinline class="w-100 hb-aspect-4-5 object-fit-cover" poster="{{ asset('assets/img/about-story.jpg') }}">
            <source src="{{ asset('assets/video/About/video4.mp4') }}" type="video/mp4">
          </video>
        </div>
        <div class="hb-md-w-1-2 hb-md-pl-6">
          <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-mb-6 hb-text-gray-900 text-uppercase hb-tracking-wide">Câu Chuyện Của <br class="hb-hidden hb-md-block"> SHOP THỜI TRANG HOÀNG BẢO</h2>
          <div class="hb-w-16 hb-h-1 hb-bg-gray-900 hb-mb-6"></div>
          <p class="hb-text-gray-600 hb-leading-loose hb-mb-5 hb-text-lg fst-italic">Khởi nguồn từ những con phố tĩnh lặng nhưng đầy ngầm sóng của nhịp sống đô thị, SHOP THỜI TRANG HOÀNG BẢO ra đời không chỉ là một thương hiệu thời trang, mà là tiếng nói của một thế hệ mới. Chúng tôi chọn sự tối giản làm ngôn ngữ, chọn bóng tối làm nền để làm nổi bật cái tôi riêng biệt.</p>
          <p class="hb-text-gray-600 hb-leading-loose hb-text-lg fst-italic">Streetwear với chúng tôi không phải là sự hầm hố dư thừa, mà là sự tinh tế trong từng đường cắt, sự chăm chút trong từng chất liệu, để mỗi cá nhân khi khoác lên mình đều cảm nhận được sự tự do và bản lĩnh.</p>
        </div>
      </div>
      <div class="d-flex hb-flex-col-reverse hb-md-flex-row align-items-center hb-gap-10 hb-md-gap-16">
        <div class="hb-md-w-1-2 hb-md-pr-6 hb-mt-10 hb-md-mt-0">
          <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-mb-6 hb-text-gray-900 text-uppercase hb-tracking-wide">Tầm Nhìn &amp; Phong Cách</h2>
          <div class="hb-w-16 hb-h-1 hb-bg-gray-900 hb-mb-6"></div>
          <p class="hb-text-gray-600 hb-leading-loose hb-mb-5 hb-text-lg fst-italic">Mang âm hưởng của phong cách Dark Mode hiện đại, SHOP THỜI TRANG HOÀNG BẢO hướng đến sự sang trọng ngầm (quiet luxury) trong thời trang đường phố. Sự phối hợp giữa sắc đen quyền lực và các gam màu trung tính tạo nên một tủ đồ không bao giờ lỗi mốt, sắc bén và đầy khí chất.</p>
          <p class="hb-text-gray-600 hb-leading-loose hb-text-lg fst-italic">Hành trình của chúng tôi là định hình lại chuẩn mực của phong cách đường phố Việt – nơi sự tối giản gặp gỡ sự nổi loạn, nơi mỗi sản phẩm là một tác phẩm nguyên bản.</p>
        </div>
        <div class="hb-md-w-1-2 hb-w-full overflow-hidden hb-rounded-2xl hb-shadow-xl hb-group">
          <video autoplay loop muted playsinline class="w-100 hb-aspect-4-5 object-fit-cover" poster="{{ asset('assets/img/about-story.jpg') }}">
            <source src="{{ asset('assets/video/About/video5.mp4') }}" type="video/mp4">
          </video>
        </div>
      </div>
    </div>
  </section>
  <section class="hb-py-20 hb-bg-white">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8">
      <div class="text-center hb-mb-12">
        <h2 class="hb-text-3xl hb-md-text-4xl hb-font-extrabold hb-text-gray-900 text-uppercase hb-tracking-wider">Giá Trị Cốt Lõi</h2>
        <div class="hb-mx-auto hb-bg-gray-900 hb-mt-6 hb-w-20 hb-h-1"></div>
      </div>
      <div class="hb-max-w-3xl mx-auto text-center position-relative hb-px-8">
        <span class="position-absolute top-0 start-0 hb-text-8xl hb-text-gray-200 opacity-75 hb-transform hb--translate-x-4 hb--translate-y-6">“</span>
        <p class="position-relative hb-text-xl hb-md-text-2xl hb-text-gray-600 hb-leading-relaxed fst-italic">Tại SHOP THỜI TRANG HOÀNG BẢO, mỗi thiết kế không chỉ là quần áo, mà là một tuyên ngôn. Chúng tôi dệt nên những câu chuyện từ<span class="fw-semibold hb-text-gray-800 hb-mx-1_5">Chất Lượng</span>thượng hạng, thôi thúc bởi ngọn lửa<span class="fw-semibold hb-text-gray-800 hb-mx-1_5">Đột Phá</span>không ngừng, và bước đi với cam kết về sự<span class="fw-semibold hb-text-gray-800 hb-mx-1_5">Bền Vững</span>— để mỗi lựa chọn của bạn không chỉ đẹp, mà còn là một giá trị gửi gắm cho tương lai.</p>
        <span class="position-absolute bottom-0 end-0 hb-text-8xl hb-text-gray-200 opacity-75 hb-transform hb-translate-x-4 hb-translate-y-6">”</span>
      </div>
    </div>
  </section>
</main>
@endsection
