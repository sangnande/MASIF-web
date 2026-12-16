<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Register;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_registration_creates_pending_user_without_signing_them_in(): void
    {
        Livewire::test(Register::class)
            ->set('data.name', 'New Member')
            ->set('data.nim', '20260001')
            ->set('data.email', 'member@example.com')
            ->set('data.angkatan', '2026')
            ->set('data.password', 'StrongPassword123!')
            ->set('data.passwordConfirmation', 'StrongPassword123!')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect('/admin/login');

        $user = User::where('email', 'member@example.com')->firstOrFail();

        $this->assertSame('pending', $user->status);
        $this->assertTrue($user->hasRole('Anggota'));
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('login')));
        $this->assertGuest();

        $user->update(['status' => 'approved', 'status_akun' => 'aktif']);

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('login')));
    }
}
