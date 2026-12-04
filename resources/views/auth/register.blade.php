@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
    <h2 class="hb-text-2xl hb-sm-text-3xl fw-bold hb-text-gray-900 text-uppercase hb-mb-2">Đăng Ký</h2>
    <p class="hb-text-sm hb-text-gray-500 hb-mb-6">Tạo tài khoản để theo dõi đơn hàng và mua sắm nhanh hơn.</p>

    <form action="{{ route('register.submit') }}" method="POST" class="hb-space-y-4" novalidate>
        @csrf
        @if($errors->any())
            <div class="hb-form-errors">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="d-grid hb-grid-cols-1 hb-sm-grid-cols-2 column-gap-4 row-gap-4 pt-2">
            @php
                $fields = [
                    ['name',                  'text',     'Họ và tên'],
                    ['email',                 'email',    'Email'],
                    ['phone',                 'tel',      'Số điện thoại'],
                    ['password',              'password', 'Mật khẩu (tối thiểu 6 ký tự)'],
                    ['password_confirmation', 'password', 'Xác nhận mật khẩu'],
                ];
            @endphp
            @foreach($fields as [$field, $type, $label])
                <div class="position-relative">
                    <input id="register-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($field) }}" class="hb-peer w-100 bg-transparent hb-border-0 hb-border-b hb-border-gray-300 hb-text-gray-900 hb-focus-outline-none hb-focus-border-rose-500 hb-focus-ring-0 hb-placeholder-transparent hb-py-1_5 hb-text-sm hb-transition-colors {{ $errors->has($field) ? 'hb-input-invalid' : '' }}" placeholder="{{ $label }}" required>
                    <label for="register-{{ $field }}" class="position-absolute hb-left-0 hb--top-3_5 hb-text-gray-500 hb-text-xs hb-transition-all hb-peer-placeholder-shown-text-sm hb-peer-placeholder-shown-top-1_5 hb-peer-focus-top-3_5 hb-peer-focus-text-xs hb-peer-focus-text-rose-600">{{ $label }}</label>
                </div>
            @endforeach
        </div>
        <button type="submit" class="w-100 hb-bg-rose-500 hb-hover-bg-rose-600 text-white hb-font-bold hb-py-2_5 text-uppercase hb-tracking-wider hb-transition-colors hb-mt-6 d-flex justify-content-center align-items-center gap-2 hb-cursor-pointer hb-text-sm border-0">Đăng Ký</button>
        <div class="text-center hb-mt-3 hb-text-xs hb-sm-text-sm hb-text-gray-500">Đã có tài khoản? <a class="hb-text-rose-500 fw-semibold hb-hover-text-rose-700 hb-transition-colors hb-ml-1" href="{{ route('login') }}">Đăng nhập</a></div>
    </form>

    @include('auth._social')
@endsection
