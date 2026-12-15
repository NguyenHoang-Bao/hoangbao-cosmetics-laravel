<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bảng lưu hội thoại chatbot tư vấn.
 *
 * - chat_sessions : mỗi phiên chat của 1 khách (khách vãng lai nhận diện bằng token
 *                   lưu trong cookie; user_id có nếu đã đăng nhập).
 *                   Cột status để sẵn cho bước chuyển nhân viên sau này.
 * - chat_messages : từng tin nhắn trong phiên (customer / bot / staff / system).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('bot'); // bot | waiting | human | closed
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained('chat_sessions')->cascadeOnDelete();
            $table->string('sender', 20);               // customer | bot | staff | system
            $table->longText('content');
            $table->json('meta')->nullable();           // sản phẩm gợi ý, tool đã gọi...
            $table->timestamps();

            $table->index(['chat_session_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_sessions');
    }
};
