@extends('layouts.staff')
@section('title', 'Theo dõi tồn kho')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Theo dõi tồn kho</h3>
    <a href="{{ route('staff.import_receipts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tạo phiếu nhập hàng</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="small text-muted">Tổng sản phẩm</div>
            <div class="fs-4 fw-bold">{{ number_format($summary['total_products']) }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="small text-muted">Tổng số lượng trong kho</div>
            <div class="fs-4 fw-bold">{{ number_format($summary['total_units'], 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <a href="{{ route('staff.inventory.index', ['filter' => 'low']) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm border-start border-4 border-danger"><div class="card-body">
                <div class="small text-muted">Sắp hết hàng (&lt; 5)</div>
                <div class="fs-4 fw-bold text-danger">{{ $summary['low'] }}</div>
            </div></div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('staff.inventory.index', ['filter' => 'out']) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm border-start border-4 border-dark"><div class="card-body">
                <div class="small text-muted">Đã hết hàng</div>
                <div class="fs-4 fw-bold text-dark">{{ $summary['out'] }}</div>
            </div></div>
        </a>
    </div>
</div>

@if($summary['low'] + $summary['out'] > 0)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-1"></i>
        Có <strong>{{ $summary['low'] + $summary['out'] }}</strong> sản phẩm tồn kho dưới 5. Vui lòng lập phiếu nhập bổ sung.
    </div>
@endif

<form method="GET" class="card card-body border-0 shadow-sm mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small mb-1">Tên sản phẩm</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Tìm theo tên...">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Danh mục</label>
            <select name="category_id" class="form-select">
                <option value="">Tất cả</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Tình trạng</label>
            <select name="filter" class="form-select">
                <option value="">Tất cả</option>
                <option value="low" @selected($filter === 'low')>Sắp hết (&lt; 5)</option>
                <option value="out" @selected($filter === 'out')>Hết hàng</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Sắp xếp</label>
            <select name="sort" class="form-select">
                <option value="stock_asc" @selected($sort === 'stock_asc')>Tồn kho tăng dần</option>
                <option value="stock_desc" @selected($sort === 'stock_desc')>Tồn kho giảm dần</option>
                <option value="name" @selected($sort === 'name')>Tên A → Z</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Lọc</button>
            <a href="{{ route('staff.inventory.index') }}" class="btn btn-outline-secondary" title="Xóa lọc"><i class="bi bi-x-lg"></i></a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Thương hiệu</th>
                    <th class="text-end">Giá bán</th>
                    <th class="text-center">Tồn kho</th>
                    <th>Tình trạng</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    @php
                        $isOut = $product->stock <= 0;
                        $isLow = !$isOut && $product->stock < 5;
                    @endphp
                    <tr class="{{ $isOut ? 'table-secondary' : ($isLow ? 'table-danger' : '') }}">
                        <td>{{ $product->id }}</td>
                        <td style="max-width: 360px;">{{ $product->name }}</td>
                        <td><small>{{ $product->category->name ?? '—' }}</small></td>
                        <td><small>{{ $product->brand->name ?? '—' }}</small></td>
                        <td class="text-end">{{ number_format($product->price, 0, ',', '.') }}đ</td>
                        <td class="text-center fw-bold">{{ $product->stock }}</td>
                        <td>
                            @if($isOut)
                                <span class="badge bg-dark">Hết hàng</span>
                            @elseif($isLow)
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> Sắp hết</span>
                            @else
                                <span class="badge bg-success">Còn hàng</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('staff.import_receipts.create', ['product_id' => $product->id]) }}" class="btn btn-sm {{ $isOut || $isLow ? 'btn-danger' : 'btn-outline-primary' }}">
                                <i class="bi bi-box-arrow-in-down"></i> Nhập thêm
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Không có sản phẩm phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection
