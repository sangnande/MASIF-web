<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggarans', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('aktif');

            $table->text('alasan_pembatalan')
                ->nullable();

            $table->timestamp('cancelled_at')
                ->nullable();

            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('anggarans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelled_by');

            $table->dropColumn([
                'status',
                'alasan_pembatalan',
                'cancelled_at',
            ]);
        });
    }
};