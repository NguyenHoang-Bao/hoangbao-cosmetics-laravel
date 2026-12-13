<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tách trạng thái thanh toán khỏi trạng thái vận hành đơn hàng + hạn thanh toán QR
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status', 30)->default('unpaid')->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
            $table->timestamp('payment_expired_at')->nullable()->after('paid_at');

            $table->index(['payment_method', 'payment_status', 'payment_expired_at'], 'orders_payment_expire_idx');
        });

        // Đồng bộ dữ liệu đơn cũ: đơn đã hoàn thành được xem là đã thanh toán
        DB::table('orders')
            ->where('status', 'completed')
            ->update([
                'payment_status' => 'paid',
                'paid_at'        => DB::raw('updated_at'),
            ]);

        // 2. Snapshot tên sản phẩm tại thời điểm đặt hàng (tránh đổi tên SP làm sai lệch hóa đơn cũ)
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('product_name')->nullable()->after('product_id');
        });

        // 3. Bảng lịch sử giao dịch SePay Webhook (chống xử lý trùng & đối soát Admin)
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sepay_id')->unique();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('order_code_matched', 50)->nullable()->index();
            $table->string('gateway', 100)->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->string('account_number', 50)->nullable();
            $table->string('sub_account', 50)->nullable();
            $table->string('transfer_type', 20)->default('in');
            $table->decimal('transfer_amount', 15, 0)->default(0);
            $table->text('content')->nullable();
            $table->string('reference_code', 100)->nullable()->index();
            $table->string('status', 30)->default('processed')->index();
            $table->string('note', 500)->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');

        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('product_name');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_payment_expire_idx');
            $table->dropColumn(['payment_status', 'paid_at', 'payment_expired_at']);
        });
    }
};
