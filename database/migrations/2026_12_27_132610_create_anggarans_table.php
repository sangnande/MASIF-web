<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggarans', function (Blueprint $table) {
            $table->id();

            $table->string('sumber_dana', 50);

            $table->decimal('jumlah_anggaran', 15, 2);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index('sumber_dana');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggarans');
    }
};
