@extends('layouts.admin')

@section('title', 'Sửa mã giảm giá')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.vouchers.index') }}" class="text-secondary text-decoration-none">Mã giảm giá</a></li>
    <li class="breadcrumb-item active">{{ $voucher->code }}</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center mb-3 pb-2">
        <h5 class="fw-bold mb-0">Chỉnh sửa mã: {{ $voucher->code }}</h5>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST" novalidate>
        @csrf @method('PUT')
        @include('admin.vouchers._form', ['voucher' => $voucher])

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-rose"><i class="bi bi-check-lg"></i> Cập nhật</button>
            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
@endsection
