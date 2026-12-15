<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}?v=2" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600;1,700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    {{-- Bootstrap 5.3 + CSS riêng của shop (lấy từ thư mục html-bootstrap/assets) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/hb-blade.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/hb-chat.css') }}" />
    <title>@yield('title', 'Trang chủ') - Shop Cosmetics</title>
    <script>
        // Ảnh lỗi -> ảnh mặc định (khai báo trong <head> để ảnh lỗi sớm vẫn gọi được)
        function imgFallback(img) { img.onerror = null; img.src = @json(config('shop.placeholder')); }
    </script>
    @stack('styles')
</head>
<body>
    <div id="root">
        <div class="d-flex flex-column min-vh-100 bg-black">
            @include('layouts.partials.header')

            @include('layouts.partials.flash')

            <main class="flex-grow-1">
                @yield('content')
            </main>

            @include('layouts.partials.footer')
            @include('layouts.partials.floating-contact')
            @include('layouts.partials.chat-widget')
        </div>
    </div>

    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/icons.js') }}"></script>
    <script src="{{ asset('assets/js/hb-blade.js') }}"></script>
    <script src="{{ asset('assets/js/hb-chat.js') }}"></script>
    @stack('scripts')
</body>
</html>
