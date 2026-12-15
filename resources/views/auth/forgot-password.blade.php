@extends('layouts.auth')

@section('title', 'Quên mật khẩu')

@section('content')
    <h2 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-text-gray-900 text-uppercase hb-mb-2">Quên Mật Khẩu</h2>
    <p class="hb-text-sm hb-text-gray-500 hb-mb-6">
        Nhập địa chỉ email đã đăng ký, hệ thống sẽ gửi liên kết đặt lại mật khẩu về hộp thư của bạn.
    </p>

    <form action="{{ route('password.email') }}" method="POST" class="hb-space-y-6" novalidate>
        @csrf
        @if($errors->any())
            <div class="hb-form-errors">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="position-relative">
            <input id="forgot-email" name="email" value="{{ old('email') }}"
                   class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors"
                   placeholder="Email đã đăng ký" required type="email" autofocus>
            <label for="forgot-email"
                   class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">
                Email đã đăng ký
            </label>
        </div>

        <button type="submit"
                class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-3 text-uppercase hb-tracking-wider hb-transition-colors hb-cursor-pointer d-flex align-items-center justify-content-center gap-2 border-0">
            Gửi Liên Kết Đặt Lại
        </button>

        <div class="text-center hb-mt-6 hb-text-sm hb-text-gray-500">
            Nhớ lại mật khẩu?
            <a class="hb-text-rose-500 fw-semibold hb-hover-text-rose-700 hb-transition-colors hb-ml-1" href="{{ route('login') }}">
                Quay lại đăng nhập
            </a>
        </div>
    </form>
@endsection
