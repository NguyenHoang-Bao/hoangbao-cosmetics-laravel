@extends('layouts.admin')

@section('title', 'Tạo mã giảm giá')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.vouchers.index') }}" class="text-secondary text-decoration-none">Mã giảm giá</a></li>
    <li class="breadcrumb-item active">Tạo mới</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center mb-3 pb-2">
        <h5 class="fw-bold mb-0">Tạo mã giảm giá mới</h5>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.vouchers.store') }}" method="POST" novalidate>
        @csrf
        @include('admin.vouchers._form', ['voucher' => null])

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-rose"><i class="bi bi-check-lg"></i> Lưu mã giảm giá</button>
            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
@endsection
