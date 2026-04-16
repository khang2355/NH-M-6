<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refund_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shipper_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('ly_do_loai', [
                'customer_refused',    // Khách từ chối nhận hàng (shipper báo)
                'not_received',        // Khách không nhận được hàng
                'wrong_item',          // Sai hàng
                'damaged',             // Hàng hỏng
                'other',               // Lý do khác
            ])->default('other');

            $table->text('ly_do')->nullable();               // Mô tả chi tiết

            $table->enum('trang_thai', [
                'pending',             // Chưa xử lý
                'processed',           // Đã xử lý
            ])->default('pending');

            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->text('ghi_chu_admin')->nullable();        // Ghi chú của admin khi xử lý

            // Hoàn tiền
            $table->boolean('da_hoan_tien')->default(false);
            $table->timestamp('hoan_tien_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refund_requests');
    }
};
