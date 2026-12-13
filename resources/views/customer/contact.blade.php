@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')
<main class="hb-bg-gray-50 hb-text-gray-900">
  <section class="position-relative d-flex align-items-center justify-content-center text-center w-100 hb-min-h-250px hb-h-35vh">
    <div class="position-absolute top-0 start-0 w-100 h-100 hb-bg-center hb-bg-cover hb-bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=2070&amp;q=80&amp;auto=format&amp;fit=crop');"></div>
    <div class="position-absolute top-0 start-0 w-100 h-100 hb-bg-black-60"></div>
    <div class="position-relative hb-z-10 hb-container mx-auto px-3">
      <h1 class="hb-text-3xl hb-md-text-5xl hb-font-bold text-uppercase hb-mb-3 text-white hb-tracking-2px">Liên Hệ Với Chúng Tôi</h1>
      <p class="hb-text-base hb-md-text-xl hb-text-rose-100 hb-tracking-1px hb-opacity-95">Shop Cosmetics luôn sẵn sàng lắng nghe và đồng hành cùng làn da của bạn</p>
    </div>
  </section>
  <section class="hb-py-12 hb-md-py-20">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8 hb-py-6">
      <div class="d-flex hb-flex-col hb-lg-flex-row hb-gap-12 hb-lg-gap-16">
        <div class="hb-lg-w-5-12">
          <h3 class="hb-text-2xl fw-bold hb-mb-8 hb-text-gray-900 text-uppercase">Thông tin liên hệ</h3>
          <div class="d-flex align-items-start hb-mb-6">
            <i data-icon="BsGeoAlt" class="hb-text-3xl hb-md-text-4xl hb-mr-5 hb-text-pink-500 flex-shrink-0"></i>
            <div>
              <h5 class="fw-semibold hb-text-lg hb-text-gray-900 hb-mb-1">Địa chỉ cửa hàng</h5>
              <p class="hb-text-gray-600 hb-mb-0 hb-leading-relaxed">140 Lê Trọng Tấn, Tây Thạnh, Tân Phú, TP.HCM</p>
            </div>
          </div>
          <div class="d-flex align-items-start hb-mb-6">
            <i data-icon="BsTelephone" class="hb-text-3xl hb-md-text-4xl hb-mr-5 hb-text-pink-500 flex-shrink-0"></i>
            <div>
              <h5 class="fw-semibold hb-text-lg hb-text-gray-900 hb-mb-1">Hotline &amp; Zalo</h5>
              <p class="hb-text-gray-600 hb-mb-0 fw-medium">
                <a href="tel:0359490221" class="hb-hover-text-pink-600 hb-transition-colors">0359 490 221</a>
              </p>
            </div>
          </div>
          <div class="d-flex align-items-start hb-mb-6">
            <i data-icon="BsEnvelope" class="hb-text-3xl hb-md-text-4xl hb-mr-5 hb-text-pink-500 flex-shrink-0"></i>
            <div>
              <h5 class="fw-semibold hb-text-lg hb-text-gray-900 hb-mb-1">Email</h5>
              <p class="hb-text-gray-600 hb-mb-0">
                <a href="mailto:contact@shopcosmetics.vn" class="hb-hover-text-pink-600 hb-transition-colors">contact@shopcosmetics.vn</a>
              </p>
            </div>
          </div>
          <div class="d-flex align-items-start hb-mb-6">
            <i data-icon="BsClock" class="hb-text-3xl hb-md-text-4xl hb-mr-5 hb-text-pink-500 flex-shrink-0"></i>
            <div>
              <h5 class="fw-semibold hb-text-lg hb-text-gray-900 hb-mb-1">Giờ mở cửa</h5>
              <p class="hb-text-gray-600 hb-mb-0">Thứ 2 - Chủ Nhật: 9:00 - 22:00</p>
            </div>
          </div>
          <div class="d-flex align-items-start hb-mb-6">
            <i data-icon="BsGlobe" class="hb-text-3xl hb-md-text-4xl hb-mr-5 hb-text-pink-500 flex-shrink-0"></i>
            <div>
              <h5 class="fw-semibold hb-text-lg hb-text-gray-900 hb-mb-4">Mạng Xã Hội</h5>
              <div class="d-flex hb-gap-2_5">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="hb-border hb-border-gray-300 hb-text-gray-700 hb-hover-border-pink-500 hb-hover-bg-pink-500 hb-hover-text-white hb-rounded-md d-flex align-items-center justify-content-center hb-w-9 hb-h-9 hb-transition-colors hb-shadow-sm hb-bg-white" title="Facebook">
                  <i data-icon="BsFacebook" class="hb-text-base"></i>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hb-border hb-border-gray-300 hb-text-gray-700 hb-hover-border-pink-500 hb-hover-bg-pink-500 hb-hover-text-white hb-rounded-md d-flex align-items-center justify-content-center hb-w-9 hb-h-9 hb-transition-colors hb-shadow-sm hb-bg-white" title="Instagram">
                  <i data-icon="BsInstagram" class="hb-text-base"></i>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="hb-border hb-border-gray-300 hb-text-gray-700 hb-hover-border-pink-500 hb-hover-bg-pink-500 hb-hover-text-white hb-rounded-md d-flex align-items-center justify-content-center hb-w-9 hb-h-9 hb-transition-colors hb-shadow-sm hb-bg-white" title="TikTok">
                  <i data-icon="BsTiktok" class="hb-text-base"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="hb-lg-w-7-12">
          <div class="hb-p-6 hb-md-p-8 hb-rounded-lg hb-border hb-border-gray-200 hb-bg-white hb-shadow-sm">
            <h3 class="hb-text-2xl fw-bold hb-mb-8 hb-text-gray-900 text-uppercase">Gửi tin nhắn cho chúng tôi</h3>
            <form id="contact-form" action="{{ route('contact.store') }}" method="POST" novalidate>
              @csrf
              @if($errors->any())
                <div class="hb-form-errors hb-mb-4">
                  @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                  @endforeach
                </div>
              @endif
              <div class="d-grid hb-grid-cols-1 hb-md-grid-cols-2 gap-3">
                <div class="hb-md-col-span-1">
                  <label class="d-block hb-text-xs fw-semibold hb-text-gray-700 text-uppercase hb-mb-1_5">Họ và Tên <span class="hb-text-pink-500">*</span>
                  </label>
                  <input class="w-100 hb-px-4 hb-py-3 hb-border hb-border-gray-300 hb-rounded-lg hb-focus-outline-none hb-focus-ring-1 hb-focus-ring-pink-500 hb-focus-border-pink-500 hb-bg-white hb-text-sm hb-transition-colors" placeholder="Họ và Tên của bạn" required type="text" name="name" value="{{ old('name', auth()->user()?->name) }}">
                </div>
                <div class="hb-md-col-span-1">
                  <label class="d-block hb-text-xs fw-semibold hb-text-gray-700 text-uppercase hb-mb-1_5">Email của bạn <span class="hb-text-pink-500">*</span>
                  </label>
                  <input class="w-100 hb-px-4 hb-py-3 hb-border hb-border-gray-300 hb-rounded-lg hb-focus-outline-none hb-focus-ring-1 hb-focus-ring-pink-500 hb-focus-border-pink-500 hb-bg-white hb-text-sm hb-transition-colors" placeholder="Email của bạn" required type="email" name="email" value="{{ old('email', auth()->user()?->email) }}">
                </div>
                <div class="hb-md-col-span-1">
                  <label class="d-block hb-text-xs fw-semibold hb-text-gray-700 text-uppercase hb-mb-1_5">Số điện thoại
                  </label>
                  <input class="w-100 hb-px-4 hb-py-3 hb-border hb-border-gray-300 hb-rounded-lg hb-focus-outline-none hb-focus-ring-1 hb-focus-ring-pink-500 hb-focus-border-pink-500 hb-bg-white hb-text-sm hb-transition-colors" placeholder="Số điện thoại" type="tel" name="phone" value="{{ old('phone', auth()->user()?->phone) }}">
                </div>
                <div class="hb-md-col-span-1">
                  <label class="d-block hb-text-xs fw-semibold hb-text-gray-700 text-uppercase hb-mb-1_5">Tiêu đề <span class="hb-text-pink-500">*</span>
                  </label>
                  <input class="w-100 hb-px-4 hb-py-3 hb-border hb-border-gray-300 hb-rounded-lg hb-focus-outline-none hb-focus-ring-1 hb-focus-ring-pink-500 hb-focus-border-pink-500 hb-bg-white hb-text-sm hb-transition-colors" placeholder="Tiêu đề (VD: Tư vấn da, đơn hàng...)" required type="text" name="subject" value="{{ old('subject', null) }}">
                </div>
                <div class="hb-col-span-1 hb-md-col-span-2">
                  <label class="d-block hb-text-xs fw-semibold hb-text-gray-700 text-uppercase hb-mb-1_5">Nội dung lời nhắn <span class="hb-text-pink-500">*</span>
                  </label>
                  <textarea name="message" rows="5" class="w-100 hb-px-4 hb-py-3 hb-border hb-border-gray-300 hb-rounded-lg hb-focus-outline-none hb-focus-ring-1 hb-focus-ring-pink-500 hb-focus-border-pink-500 hb-bg-white hb-text-sm hb-transition-colors hb-resize-none" placeholder="Nội dung lời nhắn hoặc tình trạng làn da bạn cần tư vấn..." required>{{ old('message') }}</textarea>
                </div>
                <div class="hb-col-span-1 hb-md-col-span-2 hb-mt-2">
                  <button type="submit" class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-py-3_5 hb-font-bold text-uppercase hb-tracking-wider hb-rounded-lg hb-transition-colors hb-shadow-md hb-shadow-rose-200 hb-cursor-pointer">Gửi Tin Nhắn</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="w-100">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.060360274028!2d106.62606661474933!3d10.806689092300438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752be27d8b4f4d%3A0x92dcba2950430867!2zMTQwIEzDqiBUcuG7jW5nIFThuqVuLCBUw6J5IFRo4bqhbmgsIFTDom4gUGjDuiwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCBWaWV0bmFt!5e0!3m2!1sen!2s!4v1684000000000!5m2!1sen!2s" class="w-100 hb-h-400px hb-md-h-450px hb-border-0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ Shop Cosmetics"></iframe>
  </section>
</main>
@endsection
