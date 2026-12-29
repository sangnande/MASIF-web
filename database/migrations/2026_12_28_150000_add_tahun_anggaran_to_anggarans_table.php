<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $row1 = DB::table('anggarans')->where('id', 1)->first();
        $row2 = DB::table('anggarans')->where('id', 2)->first();
        $hasAnyBudget = DB::table('anggarans')->exists();

        if (! $hasAnyBudget) {
            Schema::table('anggarans', function (Blueprint $table): void {
                $table->unsignedSmallInteger('tahun_anggaran')->nullable()->after('jumlah_anggaran');
            });

            Schema::table('anggarans', function (Blueprint $table): void {
                $table->unsignedSmallInteger('tahun_anggaran')->nullable(false)->change();
            });

            return;
        }

        if ($row1 === null) {
            throw new RuntimeException('Anggaran ID 1 tidak ditemukan untuk pemetaan tahun 2026.');
        }

        if ($row2 === null) {
            throw new RuntimeException('Anggaran ID 2 tidak ditemukan untuk pemetaan tahun 2026.');
        }

        if (
                (string) $row1->sumber_dana !== 'Dana Kas'
                || (float) $row1->jumlah_anggaran !== 100000.0
                || (string) $row1->status !== 'dibatalkan'
            ) {
            throw new RuntimeException('Data Anggaran ID 1 tidak cocok dengan pemetaan lama yang dikonfirmasi (2026).');
        }

        if (
                (string) $row2->sumber_dana !== 'Dana Utama Lembaga'
                || (float) $row2->jumlah_anggaran !== 50000.0
                || (string) $row2->status !== 'aktif'
            ) {
            throw new RuntimeException('Data Anggaran ID 2 tidak cocok dengan pemetaan lama yang dikonfirmasi (2026).');
        }

        $unmappedIds = DB::table('anggarans')
            ->whereNotIn('id', [1, 2])
            ->pluck('id');

        if ($unmappedIds->isNotEmpty()) {
            throw new RuntimeException(
                'Migration dihentikan: Anggaran lama berikut belum memiliki pemetaan tahun yang dikonfirmasi: '
                .$unmappedIds->implode(', ').'.'
            );
        }

        Schema::table('anggarans', function (Blueprint $table): void {
            $table->unsignedSmallInteger('tahun_anggaran')->nullable()->after('jumlah_anggaran');
        });

        DB::table('anggarans')
            ->whereIn('id', [1, 2])
            ->update(['tahun_anggaran' => 2026]);

        if (DB::table('anggarans')->whereNull('tahun_anggaran')->exists()) {
            throw new RuntimeException('Masih terdapat Anggaran lama tanpa tahun setelah backfill.');
        }

        Schema::table('anggarans', function (Blueprint $table): void {
            $table->unsignedSmallInteger('tahun_anggaran')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('anggarans', function (Blueprint $table): void {
            $table->dropColumn('tahun_anggaran');
        });
    }
};
