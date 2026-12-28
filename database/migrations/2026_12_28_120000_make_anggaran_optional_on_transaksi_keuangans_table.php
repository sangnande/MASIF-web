<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->dropForeign(['anggaran_id']);
        });

        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->unsignedBigInteger('anggaran_id')->nullable()->change();
        });

        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->foreign('anggaran_id')
                ->references('id')
                ->on('anggarans')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->dropForeign(['anggaran_id']);
        });

        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->unsignedBigInteger('anggaran_id')->nullable(false)->change();
        });

        Schema::table('transaksi_keuangans', function (Blueprint $table): void {
            $table->foreign('anggaran_id')
                ->references('id')
                ->on('anggarans')
                ->restrictOnDelete();
        });
    }
};
