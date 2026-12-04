<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/** Custom Rule (Lab 9 BT02): chặn từ cấm trong tên danh mục / sản phẩm */
class NoForbiddenWords implements ValidationRule
{
    /** Danh sách từ cấm, viết thường */
    public const WORDS = [
        'hàng giả', 'hàng nhái', 'fake', 'lừa đảo', 'cờ bạc', 'ma túy', 'ma tuý',
    ];

    /**
     * Gọi $fail() nghĩa là dữ liệu không hợp lệ; không gọi nghĩa là hợp lệ.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            return; // đã có rule 'string' báo lỗi
        }

        // mb_strtolower xử lý đúng chữ tiếng Việt có dấu (HÀNG GIẢ -> hàng giả).
        // Gộp nhiều khoảng trắng thành một để "hàng    giả" không lọt qua.
        $text = preg_replace('/\s+/u', ' ', mb_strtolower($value));

        foreach (self::WORDS as $word) {
            // Chỉ khớp nguyên từ: "Hàng giảm giá" KHÔNG bị coi là chứa "hàng giả"
            $pattern = '/(?<![\p{L}\p{M}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{M}\p{N}])/u';

            if (preg_match($pattern, $text)) {
                // Laravel tự thay :attribute bằng tên trường khai báo trong attributes()
                $fail("Trường :attribute không được chứa từ cấm \"{$word}\".");

                return;
            }
        }
    }
}
