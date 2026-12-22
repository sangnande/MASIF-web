<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->string('jenis_kegiatan', 20)->default('umum')->after('deskripsi');
            $table->index('jenis_kegiatan');
        });
    }

    public function down(): void
    {
        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->dropIndex(['jenis_kegiatan']);
            $table->dropColumn('jenis_kegiatan');
        });
    }
};