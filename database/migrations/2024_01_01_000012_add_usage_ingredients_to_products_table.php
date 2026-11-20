<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Thêm 2 cột mô tả chi tiết vào bảng products.
 * Theo yêu cầu: tách mô tả thành "mô tả", "công dụng", "thành phần".
 *
 * - description : đã có sẵn từ migration gốc (mô tả chung)
 * - usage       : công dụng / tác dụng của sản phẩm (thêm mới)
 * - ingredients : thành phần của sản phẩm (thêm mới)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Thêm sau cột description (afterColumn chỉ hoạt động với MySQL)
            $table->longText('usage')->nullable()->after('description');
            $table->longText('ingredients')->nullable()->after('usage');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['usage', 'ingredients']);
        });
    }
};
