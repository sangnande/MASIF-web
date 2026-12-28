<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_keuangans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggaran_id')
                ->constrained('anggarans')
                ->restrictOnDelete();

            $table->date('tanggal_transaksi');

            $table->enum('jenis_transaksi', [
                'pemasukan',
                'pengeluaran',
            ]);

            $table->decimal('jumlah', 15, 2);

            $table->text('deskripsi')->nullable();

            $table->string('status', 30)->default('valid');

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['tanggal_transaksi', 'status']);
            $table->index('jenis_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangans');
    }
};
