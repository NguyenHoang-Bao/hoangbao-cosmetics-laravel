{{-- Badge trạng thái đơn hàng. Dùng: @include('staff.partials.status-badge', ['status' => $order->status]) --}}
@php
    $badge = [
        'pending'    => ['warning text-dark', 'Chờ xác nhận'],
        'processing' => ['info text-dark', 'Đang xử lý'],
        'shipping'   => ['primary', 'Đang giao hàng'],
        'completed'  => ['success', 'Hoàn thành'],
        'cancelled'  => ['danger', 'Đã hủy'],
    ][$status] ?? ['secondary', $status];
@endphp
<span class="badge bg-{{ $badge[0] }}">{{ $badge[1] }}</span>
