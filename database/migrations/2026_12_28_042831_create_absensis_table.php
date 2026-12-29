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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id('id_absensi');
            $table->foreignId('id_sesi')->constrained('sesi_absensis', 'id_sesi')->restrictOnDelete();
            $table->foreignId('id_anggota')->constrained('anggotas', 'id_anggota')->restrictOnDelete();
            $table->foreignId('id_user_pencatat')->constrained('users')->restrictOnDelete();
            $table->dateTime('waktu_absensi');
            $table->enum('status_kehadiran', ['hadir', 'tidak_hadir']);
            $table->timestamps();
            $table->unique(['id_sesi', 'id_anggota']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
