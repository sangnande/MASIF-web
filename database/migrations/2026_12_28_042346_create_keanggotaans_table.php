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
        Schema::create('keanggotaans', function (Blueprint $table) {
            $table->id('id_keanggotaan');
            $table->foreignId('id_anggota')->constrained('anggotas', 'id_anggota')->restrictOnDelete();
            $table->foreignId('id_periode')->constrained('periodes', 'id_periode')->restrictOnDelete();
            $table->foreignId('id_divisi')->constrained('divisis', 'id_divisi')->restrictOnDelete();
            $table->foreignId('id_jabatan')->constrained('jabatans', 'id_jabatan')->restrictOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->unique(['id_anggota', 'id_periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keanggotaans');
    }
};
