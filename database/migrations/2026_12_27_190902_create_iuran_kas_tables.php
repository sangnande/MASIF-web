<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran_kas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->decimal('jumlah_tagihan', 15, 2);
            $table->decimal('total_dibayar', 15, 2)->default(0);
            $table->enum('status', [
                'belum_bayar',
                'sebagian',
                'lunas',
            ])->default('belum_bayar');

            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['user_id', 'bulan', 'tahun'],
                'iuran_kas_user_bulan_tahun_unique'
            );

            $table->index(['tahun', 'bulan', 'status']);
        });

        Schema::create('iuran_kas_pembayarans', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('iuran_kas_id')
                ->constrained('iuran_kas')
                ->cascadeOnDelete();

            $table->foreignId('transaksi_keuangan_id')
                ->nullable()
                ->constrained('transaksi_keuangans')
                ->nullOnDelete();

            $table->date('tanggal_pembayaran');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->string('metode_pembayaran', 50)->nullable();
            $table->text('keterangan')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['iuran_kas_id', 'tanggal_pembayaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran_kas_pembayarans');
        Schema::dropIfExists('iuran_kas');
    }
};
