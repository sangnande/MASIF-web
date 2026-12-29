<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peserta');
            $table->string('nomor_sertifikat')->unique();
            $table->string('nama_kegiatan');
            $table->string('jenis_event', 20)->default('umum');
            $table->string('peran', 20)->default('peserta');
            $table->string('file')->nullable();
            $table->string('status', 20)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('nama_peserta');
            $table->index('nama_kegiatan');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
