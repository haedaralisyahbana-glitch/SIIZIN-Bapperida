<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\EditModeToggle;
use App\Livewire\PohonKinerja\Index as PohonKinerjaIndex;
use App\Models\Bidang;
use App\Models\PohonKinerja;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditModeTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('Admin Perencana');
    }

    protected function buatNode(): PohonKinerja
    {
        $bidang = Bidang::create(['nama' => 'Bidang Rendalev', 'kode' => 'RENDALEV']);

        return PohonKinerja::create([
            'deskripsi' => 'Meningkatkan Kualitas Perencanaan',
            'jenis_sasaran' => 'Sasaran',
            'tahun' => 2026,
            'bidang_id' => $bidang->id,
        ]);
    }

    public function test_admin_diblokir_bermutasi_di_mode_lihat(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->assertForbidden();
    }

    public function test_admin_diizinkan_bermutasi_di_mode_edit(): void
    {
        $node = $this->buatNode();
        session(['edit_mode' => true]);

        Livewire::actingAs($this->adminUser)
            ->test(PohonKinerjaIndex::class)
            ->call('delete', $node->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('pohon_kinerja', ['id' => $node->id]);
    }

    public function test_operator_bidang_bypass_gate_mode_lihat(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $this->assertFalse($this->adminUser->canMutate('pohon-kinerja.edit'));
        $this->assertTrue($operator->canMutate('monev.input'));

        session(['edit_mode' => true]);
        $this->assertTrue($this->adminUser->canMutate('pohon-kinerja.edit'));
    }

    public function test_toggle_mengubah_session_dan_dispatch_event(): void
    {
        Livewire::actingAs($this->adminUser)
            ->test(EditModeToggle::class)
            ->assertSet('editMode', false)
            ->call('toggle')
            ->assertSet('editMode', true)
            ->assertDispatched('edit-mode-toggled', editMode: true);

        $this->assertTrue((bool) session('edit_mode'));

        Livewire::actingAs($this->adminUser)
            ->test(EditModeToggle::class)
            ->call('toggle')
            ->assertSet('editMode', false);

        $this->assertFalse((bool) session('edit_mode'));
    }

    public function test_toggle_hanya_tampil_untuk_admin_perencana(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $this->actingAs($this->adminUser)
            ->get(route('dashboard'))
            ->assertSee('Toggle Mode Edit');

        $this->actingAs($operator)
            ->get(route('dashboard'))
            ->assertDontSee('Toggle Mode Edit');
    }

    public function test_login_mereset_mode_ke_lihat(): void
    {
        $this->withSession(['edit_mode' => true]);

        Livewire::test(Login::class)
            ->set('username', $this->adminUser->username)
            ->set('password', 'password')
            ->call('login');

        $this->assertFalse((bool) session('edit_mode', true));
    }
}
