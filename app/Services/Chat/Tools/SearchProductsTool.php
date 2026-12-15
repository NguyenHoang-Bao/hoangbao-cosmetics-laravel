<?php

namespace App\Services\Chat\Tools;

use App\Models\ChatSession;
use App\Models\Product;
use App\Services\PromotionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Tìm sản phẩm đang bán và còn hàng.
 *
 * Lưu ý dữ liệu: bảng products hiện KHÔNG có cột loại da (skin_type).
 * Vì vậy tham số loai_da được lọc theo từ khoá loại da nằm trong
 * name / description / usage / ingredients (các cột này có sẵn trong schema).
 */
class SearchProductsTool extends ChatTool
{
    /**
     * Nhóm từ khoá theo loại da / vấn đề da.
     * 'triggers' dùng để nhận diện loại da khách/LLM truyền vào,
     * 'keywords' dùng để LIKE trong dữ liệu sản phẩm.
     *
     * @var array<string, array{triggers: string[], keywords: string[]}>
     */
    private const SKIN_GROUPS = [
        'da dầu' => [
            'triggers' => ['dầu', 'nhờn'],
            'keywords' => ['da dầu', 'da nhờn', 'dầu nhờn', 'bã nhờn', 'kiềm dầu', 'thoáng khí', 'oil control'],
        ],
        'da khô' => [
            'triggers' => ['khô'],
            'keywords' => ['da khô', 'khô ráp', 'dưỡng ẩm', 'cấp ẩm', 'cấp nước', 'hyaluronic', 'ceramide', 'moistur'],
        ],
        'da mụn' => [
            'triggers' => ['mụn'],
            'keywords' => ['mụn', 'bha', 'salicylic', 'niacinamide', 'tràm trà', 'rau má', 'lỗ chân lông'],
        ],
        'da nhạy cảm' => [
            'triggers' => ['nhạy cảm', 'kích ứng'],
            'keywords' => ['nhạy cảm', 'dịu nhẹ', 'không xà phòng', 'phục hồi', 'làm dịu', 'kích ứng'],
        ],
        'da hỗn hợp' => [
            'triggers' => ['hỗn hợp'],
            'keywords' => ['hỗn hợp', 'cân bằng', 'kiềm dầu', 'thoáng'],
        ],
        'nám/thâm' => [
            'triggers' => ['nám', 'thâm', 'tàn nhang', 'sáng da'],
            'keywords' => ['nám', 'tàn nhang', 'thâm', 'sáng da', 'vitamin c', 'arbutin', 'niacinamide', 'tranexamic'],
        ],
        'lão hóa' => [
            'triggers' => ['lão hóa', 'nhăn', 'chảy xệ'],
            'keywords' => ['lão hóa', 'peptide', 'retinol', 'collagen', 'chống nhăn', 'đàn hồi'],
        ],
        'chống nắng' => [
            'triggers' => ['chống nắng', 'nắng'],
            'keywords' => ['chống nắng', 'spf', 'uva', 'uvb'],
        ],
    ];

    public function name(): string
    {
        return 'search_products';
    }

    public function description(): string
    {
        return 'Tìm sản phẩm mỹ phẩm đang bán và còn hàng theo loại da, ngân sách tối đa, danh mục hoặc từ khoá. '
            . 'Chỉ trả về tối đa 5 sản phẩm kèm giá, tồn kho, thương hiệu và mô tả ngắn.';
    }

    public function parameters(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'loai_da' => [
                    'type' => 'STRING',
                    'description' => 'Loại da hoặc vấn đề da khách mô tả, ví dụ: "da dầu", "da khô", "da dầu mụn", "da nhạy cảm", "nám", "lão hóa". Bỏ trống nếu khách không đề cập.',
                ],
                'gia_toi_da' => [
                    'type' => 'NUMBER',
                    'description' => 'Ngân sách tối đa của khách, đơn vị VND. Ví dụ khách nói "dưới 300k" thì truyền 300000.',
                ],
                'danh_muc' => [
                    'type' => 'STRING',
                    'description' => 'Danh mục sản phẩm, ví dụ: "sữa rửa mặt", "kem chống nắng", "son", "mặt nạ", "kem dưỡng", "tẩy trang", "serum". Bỏ trống nếu không có.',
                ],
                'tu_khoa' => [
                    'type' => 'STRING',
                    'description' => 'Từ khoá tìm kiếm thêm (tên sản phẩm, thương hiệu, thành phần...). Bỏ trống nếu không có.',
                ],
            ],
        ];
    }

    public function run(array $args, ChatSession $session): array
    {
        $loaiDa   = trim((string) ($args['loai_da'] ?? ''));
        $tuKhoa   = trim((string) ($args['tu_khoa'] ?? ''));
        $danhMuc  = trim((string) ($args['danh_muc'] ?? ''));
        $giaToiDa = isset($args['gia_toi_da']) && is_numeric($args['gia_toi_da'])
            ? (float) $args['gia_toi_da']
            : null;

        $groups = $this->skinGroups($loaiDa);
        $hasRunningPromo = app(PromotionService::class)->runningPromotions()->isNotEmpty();

        $products = $this->fetchProducts($tuKhoa, $danhMuc, $giaToiDa, $groups, $hasRunningPromo);

        $fallbackUsed = false;

        // Nếu khách nêu nhiều vấn đề (vd "da dầu mụn") mà không sản phẩm nào khớp tất cả,
        // thử lại theo vấn đề chính (nhóm đầu tiên) để vẫn có gợi ý hữu ích.
        if ($products->isEmpty() && count($groups) > 1) {
            $products = $this->fetchProducts($tuKhoa, $danhMuc, $giaToiDa, [$groups[0]], $hasRunningPromo);
            $fallbackUsed = $products->isNotEmpty();
        }

        if ($products->isEmpty()) {
            return [
                'count'    => 0,
                'products' => [],
                'message'  => 'Không tìm thấy sản phẩm nào đang bán và còn hàng phù hợp với yêu cầu.',
            ];
        }

        $result = [
            'count'    => $products->count(),
            'products' => $products->map(fn (Product $p) => $this->present($p))->all(),
        ];

        if ($fallbackUsed) {
            $result['note'] = 'Không có sản phẩm khớp đồng thời mọi vấn đề về da; đây là gợi ý theo vấn đề chính.';
        }

        return $result;
    }

    /**
     * Tách loai_da thành các nhóm từ khoá cần khớp (AND giữa các nhóm, OR trong nhóm).
     * Nếu không nhận diện được thì dùng chính chuỗi khách nhập làm 1 từ khoá.
     *
     * @return array<int, array<int, string>>
     */
    private function skinGroups(string $loaiDa): array
    {
        $needle = Str::lower($loaiDa);
        if ($needle === '') {
            return [];
        }

        $groups = [];
        foreach (self::SKIN_GROUPS as $group) {
            foreach ($group['triggers'] as $trigger) {
                if (str_contains($needle, $trigger)) {
                    $groups[] = $group['keywords'];
                    break;
                }
            }
        }

        return $groups ?: [[$needle]];
    }

    /**
     * Lấy tối đa 5 sản phẩm phù hợp. Khi có đợt sale đang chạy, lọc ngân sách và sắp xếp
     * theo giá bán cuối cùng sau khuyến mãi (final_price) thay vì giá gốc trong DB.
     *
     * @param  array<int, array<int, string>>  $groups
     * @return Collection<int, Product>
     */
    private function fetchProducts(
        string $tuKhoa,
        string $danhMuc,
        ?float $giaToiDa,
        array $groups,
        bool $hasRunningPromo,
    ): Collection {
        if (! $hasRunningPromo) {
            return $this->query($tuKhoa, $danhMuc, $giaToiDa, $groups)
                ->limit(5)
                ->get();
        }

        $products = $this->query($tuKhoa, $danhMuc, null, $groups)->get();

        if ($giaToiDa !== null && $giaToiDa > 0) {
            $products = $products->filter(fn (Product $p) => $p->final_price <= $giaToiDa);
        }

        return $products
            ->sortBy([
                fn (Product $p) => $p->final_price,
                fn (Product $p) => $p->id,
            ])
            ->take(5)
            ->values();
    }

    /** @param array<int, array<int, string>> $groups */
    private function query(string $tuKhoa, string $danhMuc, ?float $giaToiDa, array $groups): Builder
    {
        $searchableColumns = $this->searchableTextColumns();

        $query = Product::query()
            ->with(['brand', 'category'])
            ->active()
            ->whereHas('category', fn ($c) => $c->active())
            ->where('stock', '>', 0);

        if ($tuKhoa !== '') {
            $like = '%' . $tuKhoa . '%';
            $query->where(function ($sub) use ($like, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $sub->orWhere($column, 'like', $like);
                }
                $sub->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like))
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            });
        }

        if ($danhMuc !== '') {
            $like = '%' . $danhMuc . '%';
            $query->whereHas('category', function ($c) use ($like) {
                $c->where('name', 'like', $like)->orWhere('slug', 'like', $like);
            });
        }

        if ($giaToiDa !== null && $giaToiDa > 0) {
            $query->where('price', '<=', $giaToiDa);
        }

        foreach ($groups as $terms) {
            $query->where(function ($sub) use ($terms, $searchableColumns) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';
                    foreach ($searchableColumns as $column) {
                        $sub->orWhere($column, 'like', $like);
                    }
                }
            });
        }

        return $query->orderBy('price')->orderBy('id');
    }

    /**
     * Chỉ truy vấn các cột mô tả thực sự tồn tại trong bảng products
     * (tránh lỗi nếu DB import từ file SQL cũ chưa có cột usage/ingredients).
     *
     * @return string[]
     */
    private function searchableTextColumns(): array
    {
        $candidates = ['name', 'description', 'usage', 'ingredients'];
        $existing = Schema::getColumnListing('products');
        $matched = array_values(array_intersect($candidates, $existing));

        return $matched !== [] ? $matched : ['name', 'description'];
    }

    /** Dữ liệu gọn gửi cho LLM + widget hiển thị thẻ sản phẩm. */
    private function present(Product $p): array
    {
        $finalPrice    = $p->final_price;
        $originalPrice = $p->display_original_price;

        return [
            'id'               => $p->id,
            'name'             => $p->name,
            'url'              => route('products.show', $p),
            'price'            => $finalPrice,
            'price_text'       => number_format($finalPrice, 0, ',', '.') . '₫',
            'original_price'   => $originalPrice,
            'discount_percent' => $p->discount_percent,
            'in_stock'         => $p->in_stock,
            'stock'            => (int) $p->stock,
            'brand'            => (string) ($p->brand?->name ?? ''),
            'category'         => (string) ($p->category?->name ?? ''),
            'image'            => $p->image_url,
            'description'      => Str::limit(trim(strip_tags((string) $p->description)), 200),
            'usage'            => Str::limit(trim(strip_tags((string) ($p->usage ?? ''))), 120),
        ];
    }
}
