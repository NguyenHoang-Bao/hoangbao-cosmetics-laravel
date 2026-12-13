@extends('layouts.admin')

@section('title', 'Chỉnh sửa đợt sale')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}" class="text-secondary text-decoration-none">Đợt sale</a></li>
    <li class="breadcrumb-item active">Chỉnh sửa</li>
@endsection

@section('content')
    <div class="page-head d-flex justify-content-between align-items-center mb-3 pb-2">
        <h5 class="fw-bold mb-0">Chỉnh sửa: {{ $promotion->name }}</h5>
        <a href="{{ route('admin.promotions.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.promotions.update', $promotion) }}" method="POST" novalidate>
        @csrf @method('PUT')
        @include('admin.promotions._form', ['promotion' => $promotion, 'selectedProductIds' => $selectedProductIds])

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-rose"><i class="bi bi-check-lg"></i> Cập nhật đợt sale</button>
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
@endsection
