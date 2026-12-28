<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminKeuanganSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKeuanganSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_does_not_create_account_when_development_password_is_missing(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        putenv('MASIF_ADMIN_KEUANGAN_PASSWORD');
        $_ENV['MASIF_ADMIN_KEUANGAN_PASSWORD'] = '';
        $_SERVER['MASIF_ADMIN_KEUANGAN_PASSWORD'] = '';

        $this->seed(AdminKeuanganSeeder::class);

        $this->assertFalse(User::where('email', 'admin.keuangan@masif.com')->exists());
    }

    public function test_existing_account_password_is_not_changed(): void
    {
        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $user = User::factory()->create([
            'email' => 'admin.keuangan@masif.com',
            'username' => 'admin.keuangan',
            'password' => 'original-password',
        ]);

        putenv('MASIF_ADMIN_KEUANGAN_PASSWORD=unused-password');
        $_ENV['MASIF_ADMIN_KEUANGAN_PASSWORD'] = 'unused-password';
        $_SERVER['MASIF_ADMIN_KEUANGAN_PASSWORD'] = 'unused-password';

        $this->seed(AdminKeuanganSeeder::class);

        $this->assertTrue(User::whereKey($user->id)->where('password', $user->fresh()->password)->exists());
    }
}
