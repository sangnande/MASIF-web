<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel program_kerjas.
     */
    public function up(): void
    {
        Schema::create('program_kerjas', function (Blueprint $table) {
            $table->id();

            // Data utama program kerja
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            // Status kegiatan dan administrasi (nilai sementara, menunggu persetujuan)
            $table->string('status', 30)->default('direncanakan');
            $table->string('status_proposal', 30)->default('belum_selesai');
            $table->string('status_lpj', 30)->default('belum_selesai');

            // Hanya proker yang ditandai true (dan berstatus terlaksana) yang boleh tampil di publik
            $table->boolean('tampil_publik')->default(false);

            // Siapa yang membuat dan mengubah data (merujuk ke tabel users milik Kelompok 2)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes(); // arsip, bukan hapus permanen

            $table->index('status');
            $table->index('tanggal_mulai');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_kerjas');
    }
};