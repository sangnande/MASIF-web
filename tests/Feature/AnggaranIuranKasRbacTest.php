<?php

namespace Tests\Feature;

use App\Models\Anggaran;
use App\Models\IuranKas;
use App\Models\IuranKasPembayaran;
use App\Models\TransaksiKeuangan;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleAssignmentService;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AnggaranIuranKasRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }

    public function test_budget_and_iuran_permissions_match_role_matrix(): void
    {
        $adminKeuangan = $this->withRoles('Anggota', 'Admin Keuangan');
        $superAdmin = $this->withRoles('Anggota', 'Super Admin');
        $anggota = $this->withRoles('Anggota');
        $pembina = $this->withRoles('Pembina');
        $secretary = $this->withRoles('Anggota', 'Admin Sekretaris');
        $pik = $this->withRoles('Anggota', 'Admin PIK');
        $cadre = $this->withRoles('Anggota', 'Admin Pengkaderan');

        foreach ([$adminKeuangan, $superAdmin, $anggota, $pembina, $secretary, $pik, $cadre] as $user) {
            $this->assertTrue($user->hasPermission('anggaran.view'));
            $this->assertTrue(Gate::forUser($user)->allows('viewAny', Anggaran::class));
        }

        foreach ([$adminKeuangan, $superAdmin] as $user) {
            $this->assertTrue($user->hasPermission('anggaran.manage'));
            $this->assertTrue($user->hasPermission('iuran.manage'));
            $this->assertTrue(Gate::forUser($user)->allows('viewAny', IuranKas::class));
        }

        foreach ([$anggota, $pembina, $secretary, $pik, $cadre] as $user) {
            $this->assertFalse($user->hasPermission('anggaran.manage'));
        }

        $this->assertTrue($anggota->hasPermission('iuran.view'));
        $this->assertFalse($anggota->hasPermission('iuran.manage'));
        foreach ([$pembina, $secretary, $pik, $cadre] as $user) {
            $this->assertFalse($user->canViewIuranKas());
        }
    }

    public function test_direct_iuran_urls_are_restricted_by_resource_permissions(): void
    {
        $adminKeuangan = $this->withRoles('Anggota', 'Admin Keuangan');
        $superAdmin = $this->withRoles('Anggota', 'Super Admin');
        $anggota = $this->withRoles('Anggota');
        $pembina = $this->withRoles('Pembina');

        foreach ([$adminKeuangan, $superAdmin] as $user) {
            $this->actingAs($user)->get('/admin/iuran-kas')->assertOk();
            $this->actingAs($user)->get('/admin/iuran-kas/create')->assertOk();
        }

        $this->actingAs($anggota)->get('/admin/iuran-kas')->assertOk();
        $this->actingAs($anggota)->get('/admin/iuran-kas/create')->assertForbidden();
        $this->actingAs($pembina)->get('/admin/iuran-kas')->assertForbidden();
    }

    public function test_direct_budget_urls_allow_all_internal_roles_but_only_managers_create(): void
    {
        $users = [
            $this->withRoles('Anggota', 'Admin Keuangan'),
            $this->withRoles('Anggota', 'Super Admin'),
            $this->withRoles('Anggota'),
            $this->withRoles('Pembina'),
            $this->withRoles('Anggota', 'Admin Sekretaris'),
            $this->withRoles('Anggota', 'Admin PIK'),
            $this->withRoles('Anggota', 'Admin Pengkaderan'),
        ];

        foreach ($users as $user) {
            $this->actingAs($user)->get('/admin/anggarans')->assertOk();
        }

        foreach ([0, 1] as $index) {
            $this->actingAs($users[$index])->get('/admin/anggarans/create')->assertOk();
        }

        foreach ([2, 3, 4, 5, 6] as $index) {
            $this->actingAs($users[$index])->get('/admin/anggarans/create')->assertForbidden();
        }
    }

    public function test_additional_admin_role_gets_budget_read_but_not_iuran_access_by_default(): void
    {
        $role = Role::create([
            'nama_role' => 'Admin Tambahan',
            'jenis_role' => 'admin',
            'deskripsi' => 'Role admin tambahan untuk pengujian.',
        ]);

        $this->seed(RolePermissionSeeder::class);

        $user = $this->withRoles('Anggota', 'Admin Tambahan');

        $this->assertTrue($user->hasPermission('anggaran.view'));
        $this->assertTrue(Gate::forUser($user)->allows('viewAny', Anggaran::class));
        $this->assertFalse($user->canViewIuranKas());
    }

    public function test_member_can_see_cross_member_iuran_and_history_but_cannot_manage(): void
    {
        $memberA = $this->withRoles('Anggota');
        $memberB = $this->withRoles('Anggota');

        $iuranA = IuranKas::create([
            'user_id' => $memberA->id,
            'bulan' => 1,
            'tahun' => 2026,
            'jumlah_tagihan' => 100000,
            'total_dibayar' => 50000,
            'status' => 'sebagian',
            'created_by' => $memberA->id,
        ]);
        $iuranB = IuranKas::create([
            'user_id' => $memberB->id,
            'bulan' => 1,
            'tahun' => 2026,
            'jumlah_tagihan' => 100000,
            'total_dibayar' => 50000,
            'status' => 'sebagian',
            'created_by' => $memberB->id,
        ]);

        foreach ([$iuranA, $iuranB] as $iuran) {
            $transaction = TransaksiKeuangan::create([
                'anggaran_id' => null,
                'tanggal_transaksi' => '2026-01-10',
                'jenis_transaksi' => 'pemasukan',
                'jumlah' => 50000,
                'deskripsi' => 'Pengujian lintas anggota',
                'status' => 'valid',
                'recorded_by' => $memberA->id,
            ]);

            IuranKasPembayaran::create([
                'iuran_kas_id' => $iuran->id,
                'transaksi_keuangan_id' => $transaction->id,
                'idempotency_key' => (string) \Illuminate\Support\Str::uuid(),
                'tanggal_pembayaran' => '2026-01-10',
                'jumlah_bayar' => 50000,
                'recorded_by' => $memberA->id,
            ]);
        }

        $this->actingAs($memberA);

        $this->assertSame(
            collect([$iuranA->id, $iuranB->id])->sort()->values()->all(),
            IuranKas::query()->pluck('id')->sort()->values()->all()
        );
        $this->assertSame(2, IuranKasPembayaran::count());
        $this->assertSame(2, IuranKasPembayaran::whereIn(
            'iuran_kas_id',
            [$iuranA->id, $iuranB->id]
        )->count());
        $this->assertTrue(Gate::forUser($memberA)->allows('viewAny', IuranKas::class));
        $this->assertFalse(Gate::forUser($memberA)->allows('create', IuranKas::class));
        $this->assertFalse(Gate::forUser($memberA)->allows('update', $iuranA));
        $this->get('/admin/iuran-kas')->assertOk();
        $this->get('/admin/iuran-kas/create')->assertForbidden();
    }

    public function test_seeders_preserve_custom_roles_permissions_and_assignments_and_are_idempotent(): void
    {
        $customPermission = Permission::create([
            'kode_permission' => 'custom.audit.special',
            'nama_permission' => 'Custom audit special',
            'deskripsi' => 'Permission outside seeder ownership.',
        ]);
        $customRole = Role::create([
            'nama_role' => 'Admin Tambahan Custom',
            'jenis_role' => 'admin',
            'deskripsi' => 'Custom role outside matrix.',
        ]);
        $customRole->permissions()->attach($customPermission->id_permission);

        $secretary = $this->role('Admin Sekretaris');
        $secretary->permissions()->syncWithoutDetaching([
            $customPermission->id_permission,
        ]);

        $this->seed([
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $this->assertDatabaseHas('permissions', [
            'kode_permission' => 'custom.audit.special',
        ]);
        $this->assertTrue($customRole->permissions()
            ->where('kode_permission', 'custom.audit.special')
            ->exists());
        $this->assertTrue($secretary->permissions()
            ->where('kode_permission', 'custom.audit.special')
            ->exists());

        $customRole->refresh();
        $this->assertTrue($customRole->permissions()
            ->where('kode_permission', 'anggaran.view')
            ->exists());
        $this->assertFalse($customRole->permissions()
            ->whereIn('kode_permission', ['iuran.view', 'iuran.manage'])
            ->exists());
        $this->assertTrue(Role::where('nama_role', 'Admin Tambahan Custom')->exists());

        $afterFirst = DB::table('role_permissions')
            ->orderBy('id_role')
            ->orderBy('id_permission')
            ->get(['id_role', 'id_permission'])
            ->map(fn ($row) => $row->id_role.'|'.$row->id_permission)
            ->all();

        $this->seed([
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $afterSecond = DB::table('role_permissions')
            ->orderBy('id_role')
            ->orderBy('id_permission')
            ->get(['id_role', 'id_permission'])
            ->map(fn ($row) => $row->id_role.'|'.$row->id_permission)
            ->all();

        $this->assertSame($afterFirst, $afterSecond);
    }

    private function withRoles(string $basicRole, ?string $adminRole = null): User
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'status_akun' => 'aktif',
        ]);
        $service = app(RoleAssignmentService::class);
        $service->assign($user, $this->role($basicRole));

        if ($adminRole !== null) {
            $service->assign($user, $this->role($adminRole));
        }

        return $user->fresh();
    }

    private function role(string $name): Role
    {
        return Role::query()->where('nama_role', $name)->firstOrFail();
    }
}
