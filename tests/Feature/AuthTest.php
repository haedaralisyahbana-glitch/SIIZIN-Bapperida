<?php

namespace Tests\Feature;

use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\Login;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_login_username_berhasil_redirect_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('dashboard'));
    }

    public function test_login_operator_berhasil_redirect_monev(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        Livewire::test(Login::class)
            ->set('username', $operator->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('monev.index'));
    }

    public function test_akun_nonaktif_diblokir(): void
    {
        $user = User::factory()->inactive()->create();
        $user->assignRole('Admin Perencana');

        Livewire::test(Login::class)
            ->set('username', $user->username)
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['username']);
    }

    public function test_wajib_ganti_password_redirect_ke_ganti_password(): void
    {
        $admin = User::factory()->mustChangePassword()->create();
        $admin->assignRole('Admin Perencana');

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('password.edit'));
    }

    public function test_ganti_password_membersihkan_flag(): void
    {
        $admin = User::factory()->mustChangePassword()->create();
        $admin->assignRole('Admin Perencana');

        Livewire::actingAs($admin)
            ->test(ChangePassword::class)
            ->set('current_password', 'password')
            ->set('password', 'newpassword123')
            ->set('password_confirmation', 'newpassword123')
            ->call('update')
            ->assertRedirect(route('dashboard'));

        $this->assertFalse($admin->fresh()->must_change_password);
        $this->assertTrue(Hash::check('newpassword123', $admin->fresh()->password));
    }

    public function test_ganti_password_membutuhkan_password_lama_benar(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        Livewire::actingAs($admin)
            ->test(ChangePassword::class)
            ->set('current_password', 'salah')
            ->set('password', 'newpassword123')
            ->set('password_confirmation', 'newpassword123')
            ->call('update')
            ->assertHasErrors(['current_password']);
    }
}
