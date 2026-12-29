<?php

use App\Models\ProgramKerja;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->foreignIdFor(ProgramKerja::class, 'program_kerja_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('link_drive', 500)->nullable();
            $table->string('nama_peserta')->nullable()->change();
            $table->string('nomor_sertifikat')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('sertifikats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_kerja_id');
            $table->dropColumn('link_drive');
        });
    }
};
