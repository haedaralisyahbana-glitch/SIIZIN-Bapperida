<?php

namespace Tests\Feature;

use App\Models\IndikatorRenstra;
use App\Models\IndikatorRenstraTahun;
use App\Models\User;
use Database\Seeders\IndikatorRenstraSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetadataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RolesAndPermissionsSeeder::class,
            IndikatorRenstraSeeder::class,
        ]);
    }

    public function test_menu_metadata_muncul_setelah_rencana_aksi_perubahan(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Rencana Aksi Perubahan',
            'Metadata',
            'Monev Triwulanan',
        ]);
    }

    public function test_admin_melihat_metadata_indikator_renstra_dan_keterangan_perhitungan(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        $response = $this->actingAs($admin)->get(route('metadata.index'));

        $response->assertOk();
        $this->assertSame(9, IndikatorRenstra::count());
        $response->assertSee('Metadata Indikator Tujuan, Sasaran, dan Program Renstra 2025-2029 Bapperida Kabupaten Tegal');
        $response->assertSee('Indeks Perencanaan dan Riset Inovasi');
        $response->assertSee('Persentase Hasil Riset Inovasi yang dimanfaatkan dalam Perencanaan Pembangunan Daerah');
        $response->assertSee('Indeks Perencanaan = (I1 + I2 + I3 + I4 + I5) / n');
        $response->assertSee('I1');
        $response->assertSee('90,20');
        $response->assertSee('92,34');
        $response->assertDontSee('MUHAMMAD FARIED WAJDY');
        $response->assertDontSee('NIP. 19730801 199803 1003');
    }

    public function test_periode_metadata_tersedia_untuk_lima_tahun(): void
    {
        foreach (range(2025, 2029) as $tahun) {
            $this->assertDatabaseHas('tahun', ['tahun' => $tahun, 'status' => 'aktif']);
        }

        $this->assertSame(45, IndikatorRenstraTahun::count());
    }

    public function test_hanya_admin_perencana_bisa_membuka_metadata(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $operatorResponse = $this->actingAs($operator)->get(route('dashboard'));
        $operatorResponse->assertOk()->assertDontSee('Metadata');

        $this->actingAs($operator)
            ->get(route('metadata.index'))
            ->assertForbidden();
    }
}
