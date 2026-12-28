<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran_kas_pembayarans', function (Blueprint $table) {
            $table->unique(
                'transaksi_keuangan_id',
                'iuran_pembayaran_transaksi_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('iuran_kas_pembayarans', function (Blueprint $table) {
            $table->dropUnique('iuran_pembayaran_transaksi_unique');
        });
    }
};
