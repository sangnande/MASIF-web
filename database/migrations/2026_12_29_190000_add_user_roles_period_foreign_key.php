<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $periodIds = DB::table('periodes')
            ->pluck('id_periode')
            ->all();

        DB::table('user_roles')
            ->whereNotNull('id_periode')
            ->whereNotIn('id_periode', $periodIds)
            ->update(['id_periode' => null]);

        Schema::table('user_roles', function (Blueprint $table): void {
            $table->foreign('id_periode')
                ->references('id_periode')
                ->on('periodes')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_roles', function (Blueprint $table): void {
            $table->dropForeign(['id_periode']);
        });
    }
};
