<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_absensis', function (Blueprint $table): void {
            $table->foreignId('id_periode')
                ->nullable()
                ->after('id_program')
                ->constrained('periodes', 'id_periode')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sesi_absensis', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('id_periode');
        });
    }
};
