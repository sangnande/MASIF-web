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
        Schema::create('aturan_poins', function (Blueprint $table) {
            $table->id('id_aturan_poin');
            $table->foreignId('id_periode')->constrained('periodes', 'id_periode')->restrictOnDelete();
            $table->unsignedBigInteger('id_program')->nullable();
            $table->string('nama_aturan');
            $table->string('jenis_kegiatan');
            $table->enum('jenis_poin', ['kehadiran', 'tambahan']);
            $table->string('jenis_penerima');
            $table->integer('nilai_poin');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan_poins');
    }
};
