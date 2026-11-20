{{-- Sidebar Staff - Đức --}}
@php
    $pendingCount  = \App\Models\Order::where('status', 'pending')->count();
    $lowStockCount = \App\Models\Product::where('stock', '<', 5)->count();
@endphp
<div class="staff-sidebar bg-dark text-white d-flex flex-column" style="min-width: 240px; min-height: 100vh;">
    <div class="p-3 border-bottom border-secondary">
        <div class="fw-bold"><i class="bi bi-flower1 text-danger"></i> Hoàng Bảo Cosmetics</div>
        <small class="text-white-50">Khu vực Nhân viên</small>
    </div>

    <ul class="nav flex-column p-3 gap-1">
        <li class="nav-item">
            <a href="{{ route('staff.dashboard') }}" class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Tổng quan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('staff.orders.index') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('staff.orders.*') ? 'active' : '' }}">
                <span><i class="bi bi-receipt me-2"></i>Đơn hàng</span>
                @if($pendingCount > 0)
                    <span class="badge bg-warning text-dark">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('staff.inventory.index') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('staff.inventory.*') ? 'active' : '' }}">
                <span><i class="bi bi-box-seam me-2"></i>Tồn kho</span>
                @if($lowStockCount > 0)
                    <span class="badge bg-danger">{{ $lowStockCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('staff.import_receipts.index') }}" class="nav-link {{ request()->routeIs('staff.import_receipts.*') ? 'active' : '' }}">
                <i class="bi bi-truck me-2"></i>Phiếu nhập kho
            </a>
        </li>
    </ul>

    <div class="px-3">
        <a href="{{ route('home') }}" target="_blank" class="nav-link small text-white-50 px-3"><i class="bi bi-shop me-2"></i>Xem trang cửa hàng</a>
    </div>

    <div class="mt-auto p-3 border-top border-secondary">
        @auth
            <div class="small mb-2"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</div>
            <div class="small text-white-50 mb-2">Vai trò: {{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Nhân viên' }}</div>
        @endauth
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right me-1"></i>Đăng xuất</button>
        </form>
    </div>
</div>
