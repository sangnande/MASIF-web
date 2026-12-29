<?php

namespace Tests\Feature;

use App\Models\{Anggota, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditAnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_baru_tercatat_di_audit_log(): void
    {
        $anggota = Anggota::create(['id_user' => User::factory()->create()->id, 'nama' => 'Uji', 'nim' => '000003']);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'anggota.created',
            'entity_id' => $anggota->id_anggota,
        ]);
    }
}
