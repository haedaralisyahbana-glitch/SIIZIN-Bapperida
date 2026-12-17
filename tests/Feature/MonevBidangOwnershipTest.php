<?php

namespace Tests\Feature;

use App\Livewire\Monev\Index as MonevIndex;
use App\Models\Bidang;
use App\Models\MonitoringRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MonevBidangOwnershipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        session(['edit_mode' => true]);
    }

    private function buatBidang(string $kode, string $nama): Bidang
    {
        return Bidang::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'level' => 'Bidang']);
    }

    private function buatOperator(?Bidang $bidang = null): User
    {
        $user = User::factory()->create(['bidang_id' => $bidang?->id]);
        $user->assignRole('Operator Bidang');

        return $user;
    }

    private function buatAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        return $user;
    }

    private function buatNode(?Bidang $bidang = null, ?int $parentId = null, string $pj = 'Kabid Test'): RencanaAksi
    {
        return RencanaAksi::create([
            'parent_id' => $parentId,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Aktivitas Test '.uniqid(),
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'penanggung_jawab' => $pj,
            'bidang_id' => $bidang?->id,
        ]);
    }

    public function test_operator_pemilik_bisa_menyimpan_monev(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');
        $operator = $this->buatOperator($ppm);
        $node = $this->buatNode($ppm);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->set('capaian_kinerja_ra', '75.00')
            ->set('realisasi_bulan_1', true)
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'triwulan' => 1,
            'capaian_kinerja' => 75.00,
        ]);
    }

    public function test_operator_pemilik_bisa_menyimpan_pada_node_yang_mewarisi_bidang_induk(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');

        $kegiatan = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_KEGIATAN,
            'nama' => 'Kegiatan Induk PPM',
            'bidang_id' => $ppm->id,
        ]);

        $sub = $this->buatNode(null, $kegiatan->id);
        $operator = $this->buatOperator($ppm);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $sub->id)
            ->set('capaian_kinerja_ra', '60.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $sub->id,
            'capaian_kinerja' => 60.00,
        ]);
    }

    public function test_operator_bidang_lain_hanya_bisa_melihat_tidak_bisa_mengubah(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');
        $rida = $this->buatBidang('RIDA', 'Bidang Rida');
        $node = $this->buatNode($ppm);

        $monitoring = MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 50.00,
            'status' => MonitoringRencanaAksi::STATUS_DRAFT,
        ]);

        $operatorRida = $this->buatOperator($rida);

        Livewire::actingAs($operatorRida)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->set('filterBidang', $ppm->id)
            ->assertSee('Lihat Detail')
            ->assertSee('Buka Semua')
            ->assertDontSee('Ubah Monitoring')
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->assertSee('Mode lihat')
            ->set('capaian_kinerja_ra', '99.00')
            ->call('saveInputRA')
            ->assertDispatched('notify', message: 'Anda tidak berhak mengubah data rencana aksi bidang lain.', type: 'error');

        $this->assertEquals(50.00, (float) $monitoring->refresh()->capaian_kinerja);
        $this->assertEquals(MonitoringRencanaAksi::STATUS_DRAFT, $monitoring->refresh()->status);
    }

    public function test_operator_tanpa_bidang_tidak_bisa_menyimpan(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');
        $node = $this->buatNode($ppm);
        $operator = $this->buatOperator(null);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '60.00')
            ->call('saveInputRA')
            ->assertDispatched('notify', message: 'Anda tidak berhak mengubah data rencana aksi bidang lain.', type: 'error');

        $this->assertDatabaseMissing('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
        ]);
    }

    public function test_admin_bebas_menyimpan_di_bidang_mana_pun(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');
        $node = $this->buatNode($ppm);
        $admin = $this->buatAdmin();

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '70.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'capaian_kinerja' => 70.00,
        ]);
    }

    public function test_node_tanpa_bidang_hanya_admin_yang_bisa_menginput(): void
    {
        $ppm = $this->buatBidang('PPM', 'Bidang PPM');
        $node = $this->buatNode(null);
        $operator = $this->buatOperator($ppm);
        $admin = $this->buatAdmin();

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '55.00')
            ->call('saveInputRA')
            ->assertDispatched('notify', message: 'Anda tidak berhak mengubah data rencana aksi bidang lain.', type: 'error');

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '65.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'capaian_kinerja' => 65.00,
        ]);
    }

    public function test_command_assign_bidang_memetakan_node_dari_teks_pj(): void
    {
        $this->buatBidang('PPM', 'Bidang PPM');
        $this->buatBidang('RIDA', 'Bidang Rida');

        $nodePpm = $this->buatNode(null, null, 'Kabid PPM');
        $nodeTakDikenal = $this->buatNode(null, null, 'PJ Tak Dikenal');

        $this->artisan('rencana-aksi:assign-bidang')->assertSuccessful();

        $this->assertEquals(
            Bidang::where('kode', 'PPM')->first()->id,
            $nodePpm->fresh()->bidang_id
        );
        $this->assertNull($nodeTakDikenal->fresh()->bidang_id);
    }
}
