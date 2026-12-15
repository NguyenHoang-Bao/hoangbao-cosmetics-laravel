<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Đảm bảo bảng products luôn có đủ 2 cột usage và ingredients
 * (phòng trường hợp DB được import từ file SQL cũ đã đánh dấu migration 000012 nhưng thiếu cột).
 */
return new class extends Migration
{
    public function up(): void
    {
        $hasUsage       = Schema::hasColumn('products', 'usage');
        $hasIngredients = Schema::hasColumn('products', 'ingredients');

        if ($hasUsage && $hasIngredients) {
            return;
        }

        Schema::table('products', function (Blueprint $table) use ($hasUsage, $hasIngredients) {
            if (! $hasUsage) {
                $table->longText('usage')->nullable()->after('description');
            }

            if (! $hasIngredients) {
                $table->longText('ingredients')->nullable()->after('usage');
            }
        });
    }

    public function down(): void
    {
        // Migration đồng bộ schema an toàn — không tự ý xóa cột tránh mất dữ liệu đã nhập.
    }
};
