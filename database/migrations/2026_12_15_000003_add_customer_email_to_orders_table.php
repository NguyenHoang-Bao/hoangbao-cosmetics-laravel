<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Thêm cột customer_email vào bảng orders để gửi email xác nhận đơn hàng
 * (cho cả thành viên lẫn khách vãng lai).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'customer_email')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_email', 255)->nullable()->after('customer_phone');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('orders', 'customer_email')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('customer_email');
        });
    }
};
