@extends('layouts.auth')

@section('title', 'Đặt lại mật khẩu')

@section('content')
    <h2 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-text-gray-900 text-uppercase hb-mb-2">Đặt Lại Mật Khẩu</h2>
    <p class="hb-text-sm hb-text-gray-500 hb-mb-6">
        Nhập mật khẩu mới cho tài khoản của bạn (tối thiểu 6 ký tự).
    </p>

    <form action="{{ route('password.update') }}" method="POST" class="hb-space-y-6" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        @if($errors->any())
            <div class="hb-form-errors">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="position-relative">
            <input id="reset-email" name="email" value="{{ old('email', $email) }}"
                   class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors"
                   placeholder="Email tài khoản" required type="email">
            <label for="reset-email"
                   class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">
                Email tài khoản
            </label>
        </div>

        <div class="position-relative">
            <input id="reset-password" name="password"
                   class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors"
                   placeholder="Mật khẩu mới" required type="password" autofocus>
            <label for="reset-password"
                   class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">
                Mật khẩu mới
            </label>
        </div>

        <div class="position-relative">
            <input id="reset-password-confirmation" name="password_confirmation"
                   class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent py-2 hb-transition-colors"
                   placeholder="Nhập lại mật khẩu mới" required type="password">
            <label for="reset-password-confirmation"
                   class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-sm hb-transition-all hb-peer-placeholder-shown-text-base hb-peer-placeholder-shown-top-2 hb-peer-focus-top-3_5 hb-peer-focus-text-sm hb-peer-focus-text-rose-600">
                Nhập lại mật khẩu mới
            </label>
        </div>

        <button type="submit"
                class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-3 text-uppercase hb-tracking-wider hb-transition-colors hb-cursor-pointer d-flex align-items-center justify-content-center gap-2 border-0">
            Cập Nhật Mật Khẩu
        </button>

        <div class="text-center hb-mt-6 hb-text-sm hb-text-gray-500">
            <a class="hb-text-rose-500 fw-semibold hb-hover-text-rose-700 hb-transition-colors" href="{{ route('login') }}">
                Quay lại đăng nhập
            </a>
        </div>
    </form>
@endsection
