<?php

namespace App\Models;

use App\Support\Img;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'status'];

    /**
     * Bảng categories trong SQL không có cột ảnh, nên ảnh banner cho trang chủ
     * lấy theo slug (giống file assets/js/data/categories.js của giao diện HTML).
     */
    public const BANNERS = [
        'son-moi'         => 'home-img/son-moi/soi-moi.webp',
        'kem-chong-nang'  => 'home-img/kem-chong-nang/kem-chong-nang.webp',
        'sua-rua-mat'     => 'home-img/sua-rua-mat/sua-rua-mat.webp',
        'tinh-chat'       => 'home-img/tinh-chat/tinh-chat.webp',
        'kem-duong'       => 'home-img/kem-duong/kem-duong.webp',
        'tay-trang'       => 'home-img/tay-trang/tay-trang.webp',
        'mat-na'          => 'home-img/mat-na/mat-na.webp',
        'tay-da-chet'     => 'home-img/tay-da-chet/tay-da-chet.webp',
        'cushion'         => 'home-img/cushion/cushion.webp',
        'kem-lot-nen'     => 'home-img/kem-lot-nen/kem-lot-nen.webp',
        'phan-phu'        => 'home-img/phan-phu/phan-phu.webp',
        'kem-duong-mat'   => 'home-img/kem-duong-mat/kem-duong-mat.webp',
        'cham-soc-co-the' => 'home-img/cham-soc-co-the/cham-soc-co-the.webp',
        'tpcn'            => 'home-img/tpcn/tpcn.webp',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getBannerUrlAttribute(): ?string
    {
        $path = self::BANNERS[$this->slug] ?? null;

        return $path ? Img::url($path) : null;
    }
}
