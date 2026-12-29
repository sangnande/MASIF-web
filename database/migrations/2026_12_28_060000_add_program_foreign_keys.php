<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['sesi_absensis', 'aturan_poins'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->foreign('id_program')->references('id')->on('program_kerjas')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['sesi_absensis', 'aturan_poins'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropForeign(['id_program']);
            });
        }
    }
};
