<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Giới hạn suất mua cho Đợt sale (max_uses = null nghĩa là không giới hạn)
        Schema::table('promotions', function (Blueprint $table) {
            $table->unsignedInteger('max_uses')->nullable()->after('is_active');
            $table->unsignedInteger('used_count')->default(0)->after('max_uses');
        });

        // 2. Lưu vết đợt sale áp dụng trên từng dòng chi tiết đơn (để thống kê & hoàn suất khi hủy đơn)
        Schema::table('order_details', function (Blueprint $table) {
            $table->foreignId('promotion_id')->nullable()->after('product_id')
                ->constrained('promotions')->nullOnDelete();
        });

        // 3. Bảng Mã giảm giá (Voucher / Coupon nhập tay ở trang thanh toán)
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->unsignedInteger('discount_value');
            $table->unsignedInteger('max_discount')->nullable();
            $table->unsignedInteger('min_order_amount')->default(0);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'start_at', 'end_at']);
        });

        // 4. Lưu thông tin voucher & số tiền giảm trên bảng orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('voucher_id')->nullable()->after('user_id')
                ->constrained('vouchers')->nullOnDelete();
            $table->string('voucher_code', 50)->nullable()->after('voucher_id');
            $table->decimal('discount_amount', 15, 0)->default(0)->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('voucher_id');
            $table->dropColumn(['voucher_code', 'discount_amount']);
        });

        Schema::dropIfExists('vouchers');

        Schema::table('order_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promotion_id');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn(['max_uses', 'used_count']);
        });
    }
};
