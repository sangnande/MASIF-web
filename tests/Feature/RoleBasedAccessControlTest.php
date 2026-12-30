<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Periode;
use App\Filament\Pages\RoleDashboard;
use App\Filament\Widgets\AnggotaStatsWidget;
use App\Filament\Widgets\PikStatsWidget;
use App\Filament\Widgets\PembinaStatsWidget;
use App\Filament\Widgets\PengkaderanStatsWidget;
use App\Filament\Widgets\SuperAdminStatsWidget;
use App\Filament\Widgets\KeuanganStatsWidget;
use App\Filament\Widgets\SekretarisStats;
use App\Filament\Widgets\ProgramKerjaTerdekat;
use App\Services\RoleAssignmentService;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RoleBasedAccessControlTest extends TestCase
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

    public function test_user_cannot_have_two_active_roles_of_the_same_kind(): void
    {
        $user = $this->activeUser();
        $service = app(RoleAssignmentService::class);
        $service->assign($user, $this->role('Anggota'));

        try {
            $service->assign($user, $this->role('Pembina'));
            $this->fail('A second basic role should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('role', $exception->errors());
        }

        $service->assign($user, $this->role('Admin Sekretaris'));

        try {
            $service->assign($user, $this->role('Admin Keuangan'));
            $this->fail('A second admin role should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('role', $exception->errors());
        }

        $service->changeRole($user, $this->role('Admin Keuangan'));
        $this->assertSame(
            'Admin Keuangan',
            $user->userRoles()->active()->whereHas('role', fn ($query) => $query->where('jenis_role', 'admin'))->firstOrFail()->role->nama_role,
        );
        $this->assertSame(2, $user->userRoles()->active()->count());
    }

    public function test_basic_role_cannot_be_scheduled_in_the_future(): void
    {
        $user = $this->activeUser();

        try {
            app(RoleAssignmentService::class)->assign(
                $user,
                $this->role('Anggota'),
                startDate: today()->addDay()->toDateString(),
            );
            $this->fail('A future basic role would leave the user without an active basic role.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('tanggal_mulai', $exception->errors());
        }

        $this->assertSame(0, $user->userRoles()->count());
    }

    public function test_role_period_must_exist_and_valid_period_is_saved(): void
    {
        $user = $this->activeUser();
        $service = app(RoleAssignmentService::class);

        try {
            $service->assign(
                $user,
                $this->role('Anggota'),
                periodId: 999999,
            );
            $this->fail('An invalid period should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('id_periode', $exception->errors());
        }

        $periode = Periode::query()->create([
            'nama_periode' => '2026/2027',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'status' => 'aktif',
        ]);

        $assignment = $service->assign(
            $user,
            $this->role('Anggota'),
            periodId: $periode->id_periode,
        );

        $this->assertSame($periode->id_periode, $assignment->id_periode);
        $this->assertSame(
            $periode->nama_periode,
            $assignment->periode->nama_periode,
        );
    }

    public function test_role_dashboard_uses_role_specific_widgets(): void
    {
        $cases = [
            ['Anggota', AnggotaStatsWidget::class],
            ['Pembina', PembinaStatsWidget::class],
            ['Admin PIK', PikStatsWidget::class],
            ['Admin Sekretaris', SekretarisStats::class],
            ['Admin Keuangan', KeuanganStatsWidget::class],
            ['Admin Pengkaderan', PengkaderanStatsWidget::class],
            ['Super Admin', SuperAdminStatsWidget::class],
        ];

        foreach ($cases as [$roleName, $widgetClass]) {
            $user = $this->withRole(
                $roleName === 'Pembina' ? 'Pembina' : 'Anggota',
                ...($roleName === 'Anggota' || $roleName === 'Pembina' ? [] : [$roleName])
            );
            $this->actingAs($user);
            $widgets = app(RoleDashboard::class)->getWidgets();

            $this->assertContains($widgetClass, $widgets);
        }

        $secretary = $this->withRole('Anggota', 'Admin Sekretaris');
        $this->actingAs($secretary);
        $this->assertContains(
            ProgramKerjaTerdekat::class,
            app(RoleDashboard::class)->getWidgets(),
        );

        $this->assertSame(
            ['Anggota', 'Admin Sekretaris'],
            app(RoleDashboard::class)->getRoleBadges(),
        );
    }

    public function test_unverified_or_inactive_account_cannot_access_panel(): void
    {
        $user = User::factory()->unverified()->create(['status_akun' => 'aktif']);
        app(RoleAssignmentService::class)->assign($user, $this->role('Anggota'));

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('login')));

        $user->forceFill(['email_verified_at' => now(), 'status_akun' => 'nonaktif'])->save();
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('login')));

        $user->forceFill(['status_akun' => 'aktif'])->save();
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('login')));
    }

    public function test_pembina_cannot_open_certificate_or_view_audit_log(): void
    {
        $user = $this->withRole('Pembina');

        $this->assertFalse(Gate::forUser($user)->allows('view', 'App\Models\Sertifikat'));
        $this->assertFalse(Gate::forUser($user)->allows('viewAny', 'App\Models\AuditLog'));
    }

    public function test_member_can_open_certificate_but_cannot_manage_program_work(): void
    {
        $user = $this->withRole('Anggota');

        $this->assertTrue($user->hasPermission('sertifikat.open'));
        $this->assertTrue(Gate::forUser($user)->allows('open', 'App\Models\Sertifikat'));
        $this->assertFalse(Gate::forUser($user)->allows('create', 'App\Models\ProgramKerja'));
    }

    public function test_admin_roles_are_separated_and_member_finance_permission_is_read_only(): void
    {
        $secretary = $this->withRole('Anggota', 'Admin Sekretaris');
        $financeAdmin = $this->withRole('Anggota', 'Admin Keuangan');
        $superAdmin = $this->withRole('Anggota', 'Super Admin');

        $this->assertFalse(Gate::forUser($secretary)->allows('create', 'App\Models\TransaksiKeuangan'));
        $this->assertFalse(Gate::forUser($secretary)->allows('cancel', 'App\Models\TransaksiKeuangan'));
        $this->assertTrue(Gate::forUser($financeAdmin)->allows('create', 'App\Models\TransaksiKeuangan'));
        $this->assertTrue(Gate::forUser($financeAdmin)->allows('cancel', 'App\Models\TransaksiKeuangan'));
        $this->assertTrue(Gate::forUser($secretary)->allows('viewAny', 'App\Models\TransaksiKeuangan'));
        $this->assertFalse(Gate::forUser($this->withRole('Anggota'))->allows('create', 'App\Models\TransaksiKeuangan'));
        $this->assertFalse($superAdmin->hasPermission('transaksi.manage'));
    }

    public function test_direct_url_to_unauthorized_resource_returns_403(): void
    {
        $user = $this->withRole('Anggota');

        Route::get('/_test/internal/proker', function () {
            abort_unless(Gate::allows('create', 'App\Models\ProgramKerja'), 403);

            return response()->noContent();
        })->middleware('auth');

        $this->actingAs($user)->get('/_test/internal/proker')->assertForbidden();
    }

    private function activeUser(): User
    {
        return User::factory()->create([
            'email_verified_at' => now(),
            'status_akun' => 'aktif',
        ]);
    }

    private function withRole(string $basicRole, ?string $adminRole = null): User
    {
        $user = $this->activeUser();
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
