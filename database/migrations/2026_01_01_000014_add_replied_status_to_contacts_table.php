<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Đồng bộ cột ENUM trên MySQL thật (dump SQL cũ chỉ có 'unread','read', thiếu 'replied')
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `contacts` MODIFY `status` ENUM('unread','read','replied') NOT NULL DEFAULT 'unread'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("UPDATE `contacts` SET `status` = 'read' WHERE `status` = 'replied'");
            DB::statement("ALTER TABLE `contacts` MODIFY `status` ENUM('unread','read') NOT NULL DEFAULT 'unread'");
        }
    }
};
