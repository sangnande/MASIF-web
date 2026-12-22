<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'id_role')) {
            foreach (Schema::getForeignKeys('users') as $foreignKey) {
                if (in_array('id_role', $foreignKey['columns'], true)) {
                    Schema::table('users', fn (Blueprint $table) => $table->dropForeign($foreignKey['name'] ?? ['id_role']));
                }
            }

            foreach (Schema::getIndexes('users') as $index) {
                if (! $index['primary'] && in_array('id_role', $index['columns'], true)) {
                    Schema::table('users', fn (Blueprint $table) => $table->dropIndex($index['name']));
                }
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'id_role')) {
                $table->dropColumn('id_role');
            }

            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique();
            }

            if (! Schema::hasColumn('users', 'status_akun')) {
                $table->string('status_akun')->default('pending')->index();
            }
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id('id_role');
            $table->string('nama_role')->unique();
            $table->enum('jenis_role', ['dasar', 'admin'])->index();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id('id_permission');
            $table->string('nama_permission');
            $table->string('kode_permission')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table): void {
            $table->id('id_user_role');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_role')->constrained('roles', 'id_role')->cascadeOnDelete();
            $table->unsignedBigInteger('id_periode')->nullable()->index();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_berakhir')->nullable()->index();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->index();
            $table->timestamps();
            $table->index(['id_user', 'status', 'tanggal_berakhir']);
            // TODO-VALIDASI: role admin bersifat global; id_periode belum dipakai untuk filter akses.
            // TODO-VALIDASI: kategori role aktif dijaga service dengan row lock; constraint unik portable belum tersedia.
        });

        if (Schema::hasTable('periodes') && Schema::hasColumn('periodes', 'id')) {
            Schema::table('user_roles', function (Blueprint $table): void {
                $table->foreign('id_periode')->references('id')->on('periodes')->nullOnDelete();
            });
        }

        Schema::create('role_permissions', function (Blueprint $table): void {
            $table->foreignId('id_role')->constrained('roles', 'id_role')->cascadeOnDelete();
            $table->foreignId('id_permission')->constrained('permissions', 'id_permission')->cascadeOnDelete();
            $table->primary(['id_role', 'id_permission']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');

        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            }

            if (Schema::hasColumn('users', 'status_akun')) {
                $table->dropIndex(['status_akun']);
                $table->dropColumn('status_akun');
            }
        });
    }
};
