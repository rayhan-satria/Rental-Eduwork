<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kolom untuk pembayaran online: nomor order di Midtrans dan alamat halaman bayarnya
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_order_id', 60)->nullable()->unique()->after('payment_proof');
            $table->string('gateway_redirect_url', 255)->nullable()->after('gateway_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_order_id']);
            $table->dropColumn(['gateway_order_id', 'gateway_redirect_url']);
        });
    }
};
