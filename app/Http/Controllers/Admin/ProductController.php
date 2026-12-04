<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Danh sách sản phẩm + tìm kiếm + lọc + sắp xếp + phân trang
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'brand_id', 'status', 'stock', 'sort']);

        $query = Product::with(['category', 'brand']); // Eager loading: tránh N+1 query

        // Tìm theo tên sản phẩm
        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        // Lọc theo danh mục / thương hiệu / trạng thái
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        // Lọc theo tồn kho
        if (($filters['stock'] ?? null) === 'low') {
            $query->where('stock', '<', 5); // sắp hết + hết hàng
        } elseif (($filters['stock'] ?? null) === 'out') {
            $query->where('stock', '<=', 0);
        } elseif (($filters['stock'] ?? null) === 'in') {
            $query->where('stock', '>', 0);
        }

        // Sắp xếp
        match ($filters['sort'] ?? 'newest') {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc'   => $query->orderBy('name'),
            'stock_asc'  => $query->orderBy('stock'),
            default      => $query->latest('id'),
        };

        $products = $query->paginate(10)->withQueryString();

        $categories = Category::orderBy('name')->get(['id', 'name']);
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        return view('admin.products.index', compact('products', 'categories', 'brands', 'filters'));
    }

    // Form thêm mới
    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'status']);
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        return view('admin.products.create', compact('categories', 'brands'));
    }

    // Lưu sản phẩm mới
    public function store(StoreProductRequest $request)
    {
        // Dữ liệu đã được Form Request kiểm tra xong trước khi vào đến đây
        $data = $request->validated();

        $data['slug'] = $this->makeUniqueSlug($data['name']);
        $data['original_price'] = $data['original_price'] ?? $data['price'];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->uploadImage($request->file('thumbnail'), Product::UPLOAD_DIR);
        } else {
            $data['thumbnail'] = $data['thumbnail_url'] ?? null;
        }
        unset($data['thumbnail_url']);

        // Mass assignment: chỉ các cột khai báo trong $fillable của Model mới được lưu
        $product = Product::create($data);

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    // Xem chi tiết sản phẩm
    public function show(Product $product)
    {
        // load() = eager loading sau khi đã có model (Route Model Binding)
        $product->load(['category', 'brand'])
            ->loadCount('orderDetails')
            ->loadSum('orderDetails as total_sold', 'quantity');

        return view('admin.products.show', compact('product'));
    }

    // Form chỉnh sửa
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'status']);
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    // Cập nhật sản phẩm
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Đổi tên thì tạo lại slug
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->makeUniqueSlug($data['name'], $product->id);
        }
        $data['original_price'] = $data['original_price'] ?? $data['price'];

        if ($request->hasFile('thumbnail')) {
            $this->deleteUploadedImage($product->thumbnail);
            $data['thumbnail'] = $this->uploadImage($request->file('thumbnail'), Product::UPLOAD_DIR);
        } elseif (!empty($data['thumbnail_url'])) {
            $data['thumbnail'] = $data['thumbnail_url'];
        }
        unset($data['thumbnail_url']);

        $product->update($data);

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa sản phẩm
    public function destroy(Product $product)
    {
        // Sản phẩm đã có trong đơn hàng / phiếu nhập thì không xóa được (khóa ngoại),
        // gợi ý chuyển sang trạng thái "Ẩn" để giữ lịch sử.
        if ($product->orderDetails()->exists() || $product->importReceiptDetails()->exists()) {
            return redirect()->back()
                ->with('error', 'Sản phẩm đã phát sinh đơn hàng/phiếu nhập nên không thể xóa. Hãy chuyển trạng thái sang "Ẩn".');
        }

        $this->deleteUploadedImage($product->thumbnail);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }

    // ================== HÀM PHỤ ==================

    // Tạo slug không trùng: "son-kem-li", nếu trùng thì "son-kem-li-2", "son-kem-li-3"...
    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
