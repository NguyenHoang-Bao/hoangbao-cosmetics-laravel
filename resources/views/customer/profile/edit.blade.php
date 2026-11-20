@extends('layouts.app')

@section('title', 'Tài khoản của tôi')

@section('content')
<main class="hb-bg-gray-50 min-vh-100 hb-py-10 hb-text-gray-900">
    <div class="hb-container mx-auto hb-px-4 hb-sm-px-6 hb-lg-px-8" style="max-width: 1100px;">
        @include('layouts.partials.breadcrumb', ['items' => [['label' => 'Tài khoản của tôi']]])

        <div class="hb-card hb-card-body mb-4 d-flex flex-wrap align-items-center gap-3">
            <div class="hb-w-16 hb-h-16 rounded-pill hb-bg-rose-100 hb-text-rose-600 d-flex align-items-center justify-content-center fw-bold hb-text-2xl overflow-hidden">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="" class="w-100 h-100 object-fit-cover">
                @else
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                @endif
            </div>
            <div class="flex-grow-1">
                <h1 class="hb-text-xl fw-bold mb-0">{{ $user->name }}</h1>
                <div class="hb-text-sm hb-text-gray-500">&#64;{{ $user->username }} · Thành viên từ {{ $user->created_at?->format('m/Y') }}</div>
            </div>
            <div class="d-flex gap-4 text-center">
                <div><div class="hb-text-xl fw-bold">{{ $stats['orders'] }}</div><div class="hb-text-xs hb-text-gray-500">Đơn hàng</div></div>
                <div><div class="hb-text-xl fw-bold">{{ $stats['completed'] }}</div><div class="hb-text-xs hb-text-gray-500">Hoàn thành</div></div>
                <div><div class="hb-text-xl fw-bold hb-text-rose-600">{{ number_format($stats['spent'], 0, ',', '.') }}₫</div><div class="hb-text-xs hb-text-gray-500">Đã chi tiêu</div></div>
            </div>
        </div>

        @if($errors->any())
            <div class="hb-form-errors mb-4">@foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <form action="{{ route('profile.update') }}" method="POST" class="hb-card">
                    @csrf @method('PUT')
                    <div class="hb-card-head"><h2 class="hb-text-lg fw-bold mb-0">Thông tin cá nhân</h2></div>
                    <div class="hb-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="hb-label" for="name">Họ và tên</label>
                                <input id="name" name="name" class="hb-field" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="hb-label" for="email">Email</label>
                                <input id="email" name="email" type="email" class="hb-field" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="hb-label" for="phone">Số điện thoại</label>
                                <input id="phone" name="phone" type="tel" class="hb-field" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                        </div>
                        <button type="submit" class="hb-btn hb-btn-primary mt-4">Lưu thay đổi</button>
                    </div>
                </form>

                <form action="{{ route('profile.password') }}" method="POST" class="hb-card mt-4">
                    @csrf @method('PUT')
                    <div class="hb-card-head"><h2 class="hb-text-lg fw-bold mb-0">Đổi mật khẩu</h2></div>
                    <div class="hb-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="hb-label" for="current_password">Mật khẩu hiện tại</label>
                                <input id="current_password" name="current_password" type="password" class="hb-field" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="hb-label" for="password">Mật khẩu mới</label>
                                <input id="password" name="password" type="password" class="hb-field" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="hb-label" for="password_confirmation">Nhập lại mật khẩu mới</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" class="hb-field" required>
                            </div>
                        </div>
                        <button type="submit" class="hb-btn hb-btn-dark mt-4">Đổi mật khẩu</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="hb-card">
                    <div class="hb-card-head d-flex justify-content-between align-items-center">
                        <h2 class="hb-text-lg fw-bold mb-0">Đơn hàng gần đây</h2>
                        <a href="{{ route('orders.history') }}" class="hb-text-sm fw-semibold hb-text-rose-600">Xem tất cả</a>
                    </div>
                    <div class="hb-card-body d-flex flex-column gap-3">
                        @forelse($recentOrders as $order)
                            <a href="{{ route('orders.show', $order) }}" class="d-flex justify-content-between align-items-center p-3 rounded-3 border hb-hover-border-rose-300 hb-text-gray-900">
                                <div>
                                    <div class="fw-bold hb-text-sm">{{ $order->order_code }}</div>
                                    <div class="hb-text-xs hb-text-gray-500">{{ $order->created_at?->format('d/m/Y') }} · {{ number_format($order->total_amount, 0, ',', '.') }}₫</div>
                                </div>
                                <span class="hb-status hb-status-{{ $order->status }}">{{ $order->status_label }}</span>
                            </a>
                        @empty
                            <p class="hb-text-sm hb-text-gray-500 mb-0">Bạn chưa có đơn hàng nào.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
