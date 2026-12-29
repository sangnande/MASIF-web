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
        Schema::create('sesi_absensis', function (Blueprint $table) {
            $table->id('id_sesi');
            $table->unsignedBigInteger('id_program')->nullable();
            $table->foreignId('id_user_pembuat')->constrained('users')->restrictOnDelete();
            $table->string('nama_sesi');
            $table->enum('jenis_kegiatan', ['rapat_rutin', 'internal', 'pengkaderan', 'program_kerja', 'lainnya']);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draf', 'final'])->default('draf');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesi_absensis');
    }
};
