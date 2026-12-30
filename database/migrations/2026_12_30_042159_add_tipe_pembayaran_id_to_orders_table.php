<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Set null kalau tipe pembayaran dihapus supaya riwayat order tetap ada
            $table->foreignId('tipe_pembayaran_id')
                ->nullable()
                ->after('event_id')
                ->constrained('tipe_pembayarans')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tipe_pembayaran_id');
        });
    }
};
