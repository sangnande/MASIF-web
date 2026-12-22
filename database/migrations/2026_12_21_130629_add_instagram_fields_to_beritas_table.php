<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->string('link_instagram', 500)->nullable()->after('isi');
            $table->string('foto')->nullable()->after('link_instagram');
            $table->longText('isi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropColumn(['link_instagram', 'foto']);
            $table->longText('isi')->nullable(false)->change();
        });
    }
};