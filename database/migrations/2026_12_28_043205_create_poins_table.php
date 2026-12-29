<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up(): void
    {
        Schema::create('poins', function (Blueprint $table) {
            $table->id('id_poin');
            $table->foreignId('id_anggota')->constrained('anggotas', 'id_anggota')->restrictOnDelete();
            $table->foreignId('id_aturan_poin')->constrained('aturan_poins', 'id_aturan_poin')->restrictOnDelete();
            $table->foreignId('id_sesi')->constrained('sesi_absensis', 'id_sesi')->restrictOnDelete();
            $table->foreignId('id_absensi')->nullable()->constrained('absensis', 'id_absensi')->restrictOnDelete();
            $table->foreignId('id_user_pencatat')->nullable()->constrained('users')->restrictOnDelete();
            $table->date('tanggal');
            $table->integer('jumlah_poin');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->unique(['id_absensi', 'id_aturan_poin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poins');
    }
};
