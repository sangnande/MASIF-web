<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran_kas_pembayarans', function (Blueprint $table) {
            $table->uuid('idempotency_key')
                ->nullable()
                ->after('transaksi_keuangan_id');

            $table->unique(
                'idempotency_key',
                'iuran_pembayaran_idempotency_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('iuran_kas_pembayarans', function (Blueprint $table) {
            $table->dropUnique('iuran_pembayaran_idempotency_unique');
            $table->dropColumn('idempotency_key');
        });
    }
};
