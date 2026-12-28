<?php

namespace Tests\Feature;

use App\Models\{Anggota, Role, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PembinaBukanAnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_pembina_ditolak_sebagai_anggota(): void
    {
        $user = User::factory()->create();
        $role = Role::where('nama_role', 'Pembina')->first()
            ?? Role::forceCreate(['nama_role' => 'Pembina', 'jenis_role' => 'dasar']);
        $user->userRoles()->forceCreate([
            'id_role' => $role->getKey(), 'tanggal_mulai' => today()->toDateString(), 'status' => 'aktif',
        ]);

        $this->expectException(ValidationException::class);
        Anggota::create(['id_user' => $user->id, 'nama' => 'Pembina', 'nim' => '000002']);
    }
}
