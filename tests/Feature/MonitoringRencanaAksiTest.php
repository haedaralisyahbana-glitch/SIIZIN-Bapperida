<?php

namespace Tests\Feature;

use App\Livewire\Monev\Index as MonevIndex;
use App\Models\Bidang;
use App\Models\IndikatorRenstra;
use App\Models\MonitoringIndikatorRenstra;
use App\Models\MonitoringRencanaAksi;
use App\Models\PeriodLock;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\User;
use App\Services\MonitoringRencanaAksiService;
use Database\Seeders\IndikatorRenstraSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class MonitoringRencanaAksiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        session(['edit_mode' => true]);
    }

    private function createUserWithRole(string $role, ?Bidang $bidang = null): User
    {
        $user = User::factory()->create(['bidang_id' => $bidang?->id]);
        $user->assignRole($role);

        return $user;
    }

    private function buatBidangPpm(): Bidang
    {
        return Bidang::firstOrCreate(
            ['kode' => 'PPM'],
            ['nama' => 'Bidang PPM', 'level' => 'Bidang'],
        );
    }

    private function createRencanaAksiNode(string $jenis = RencanaAksi::JENIS_SUB_KEGIATAN, ?int $parentId = null, ?Bidang $bidang = null): RencanaAksi
    {
        return RencanaAksi::create([
            'parent_id' => $parentId,
            'tahun' => 2026,
            'jenis' => $jenis,
            'nama' => 'Rencana Aksi '.$jenis.' Test',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'penanggung_jawab' => 'Kepala Badan',
            'bidang_id' => $bidang?->id,
        ]);
    }

    public function test_operator_bisa_akses_halaman_monev_rencana_aksi(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');

        RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_TUJUAN,
            'nama' => 'Tujuan Kinerja Test',
        ]);
        $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN);

        $this->actingAs($operator)
            ->get(route('monev.index'))
            ->assertOk()
            ->assertSee('Monev Triwulanan')
            ->assertSee('Rencana Aksi');
    }

    public function test_halaman_monev_bisa_filter_dan_berpindah_antar_bidang(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');

        $bidangPPM = Bidang::create([
            'kode' => 'PPM',
            'nama' => 'Bidang PPM',
            'level' => 'Bidang',
        ]);

        $bidangRendalev = Bidang::create([
            'kode' => 'RENDALEV',
            'nama' => 'Bidang Rendalev',
            'level' => 'Bidang',
        ]);

        RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Aktivitas Bidang PPM',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'penanggung_jawab' => 'Kabid PPM',
        ]);

        RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Aktivitas Bidang Rendalev',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'penanggung_jawab' => 'Kabid Rendalev',
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->assertSee('Semua Bidang')
            ->assertSee('Bidang PPM')
            ->assertSee('Bidang Rendalev')
            ->assertSee('Aktivitas Bidang PPM')
            ->assertSee('Aktivitas Bidang Rendalev')
            ->set('filterBidang', $bidangPPM->id)
            ->assertSee('Aktivitas Bidang PPM')
            ->assertDontSee('Aktivitas Bidang Rendalev')
            ->set('filterBidang', $bidangRendalev->id)
            ->assertSee('Aktivitas Bidang Rendalev')
            ->assertDontSee('Aktivitas Bidang PPM')
            ->set('filterBidang', null)
            ->assertSee('Aktivitas Bidang PPM')
            ->assertSee('Aktivitas Bidang Rendalev');
    }

    public function test_pimpinan_hanya_bisa_view(): void
    {
        $pimpinan = $this->createUserWithRole('Pimpinan');

        $this->actingAs($pimpinan)
            ->get(route('monev.index'))
            ->assertOk();
    }

    public function test_kolom_hasil_checkbox_dan_input_per_triwulanan_terpisah(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');
        $node = $this->createRencanaAksiNode();

        RealisasiRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'realisasi_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);

        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 80.00,
            'status' => 'draft',
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Rencana (12 Bln)')
            ->assertSee('Realisasi (12 Bln)')
            ->assertSee('Capaian TW')
            ->assertSee('Target Tahunan')
            ->assertSee('Rumus Metadata')
            ->assertSee('Catatan / Rekomendasi')
            ->assertSee('Status & Aksi')
            ->assertSee('80,00')
            ->assertDontSee('Σ Capaian')
            ->assertDontSee('% Berjalan')
            ->assertDontSee('Progres Fisik');
    }

    public function test_metadata_rumus_dapat_dihitung_dan_disimpan_otomatis(): void
    {
        $this->seed(IndikatorRenstraSeeder::class);
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $metadata = IndikatorRenstra::where('kode_indikator', 'RENSTRA-2025-09')->firstOrFail();
        $node = $this->createRencanaAksiNode(bidang: $bidang);
        $node->update(['indikator' => $metadata->indikator]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSee('Rumus Metadata')
            ->assertSee('Persentase Hasil Riset Inovasi yang dimanfaatkan dalam Perencanaan Pembangunan Daerah')
            ->assertSet('metadataRenstraId', $metadata->id)
            ->set('metadataOperands.numerator', '3,9')
            ->set('metadataOperands.denominator', '5')
            ->set('metadataTarget', '100')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $node->refresh();
        $this->assertSame($metadata->id, $node->indikator_renstra_id);
        $this->assertSame('auto', $node->metadata_mapping_source);
        $this->assertDatabaseHas('monitoring_indikator_renstra', [
            'rencana_aksi_id' => $node->id,
            'indikator_renstra_id' => $metadata->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_formula' => 78,
            'capaian_terpakai' => 78,
        ]);
    }

    public function test_metadata_dapat_dipilih_manual_saat_tidak_ada_cocok_otomatis(): void
    {
        $this->seed(IndikatorRenstraSeeder::class);
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $metadata = IndikatorRenstra::where('kode_indikator', 'RENSTRA-2025-04')->firstOrFail();
        $node = $this->createRencanaAksiNode(bidang: $bidang);
        $node->update(['indikator' => 'Indikator tanpa metadata yang sama']);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('metadataMappingMode', 'manual')
            ->set('metadataRenstraId', $metadata->id)
            ->set('metadataOperands.numerator', '9')
            ->set('metadataOperands.denominator', '10')
            ->set('metadataTarget', '100')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $node->refresh();
        $this->assertSame($metadata->id, $node->indikator_renstra_id);
        $this->assertSame('manual', $node->metadata_mapping_source);
        $this->assertDatabaseHas('monitoring_indikator_renstra', [
            'rencana_aksi_id' => $node->id,
            'indikator_renstra_id' => $metadata->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_formula' => 90,
        ]);
    }

    public function test_monev_menampilkan_rencana_aksi_dan_induk_sub_kegiatan(): void
    {
        $this->seed(IndikatorRenstraSeeder::class);
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(bidang: $bidang);
        $parent->update(['nama' => 'Sub Kegiatan Perencanaan']);
        $metadata = IndikatorRenstra::where('kode_indikator', 'RENSTRA-2025-04')->firstOrFail();
        $parent->update(['indikator_renstra_id' => $metadata->id, 'metadata_mapping_source' => 'manual']);
        $action = RencanaAksi::create([
            'parent_id' => $parent->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'nama' => 'Rencana Aksi Penyusunan RKPD',
            'indikator' => 'Persentase keselarasan program',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'bidang_id' => $bidang->id,
        ]);

        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $action->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 60,
            'status' => 'draft',
        ]);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $parent->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 80,
            'status' => 'draft',
        ]);
        MonitoringIndikatorRenstra::create([
            'rencana_aksi_id' => $parent->id,
            'indikator_renstra_id' => $metadata->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'formula_key' => 'ratio_percent',
            'formula_snapshot' => $metadata->formula_perhitungan,
            'target_nilai' => 100,
            'capaian_formula' => 78,
            'capaian_terpakai' => 78,
            'operand_values' => ['numerator' => 78, 'denominator' => 100],
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Rencana Aksi')
            ->assertSee('Sub Kegiatan / Induk')
            ->assertSee('Rencana Aksi Penyusunan RKPD')
            ->assertSee('Sub Kegiatan Perencanaan')
            ->assertSee('Capaian SK')
            ->assertSee('Selisih')
            ->assertSee('78,00')
            ->assertSee('-18,00%')
            ->assertSee('Induk Sub Kegiatan')
            ->call('openInputRA', $action->id)
            ->assertSet('metadataInherited', true)
            ->set('metadataOperands.numerator', '78')
            ->set('metadataOperands.denominator', '100')
            ->call('saveInputRA')
            ->assertHasNoErrors();
    }

    public function test_operator_bisa_entri_realisasi_pelaksanaan_dan_capaian(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->set('capaian_kinerja_ra', '45')
            ->set('realisasi_anggaran', '25000000')
            ->set('realisasi_bulan_1', true)
            ->set('realisasi_bulan_2', true)
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 45,
            'realisasi_anggaran' => 25000000,
        ]);
        $this->assertDatabaseHas('realisasi_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
        ]);
    }

    public function test_admin_perencana_bisa_entri_realisasi_pelaksanaan(): void
    {
        $bidang = $this->buatBidangPpm();
        $admin = $this->createUserWithRole('Admin Perencana');
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->set('capaian_kinerja_ra', '55')
            ->set('realisasi_anggaran', '15000000')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 55,
        ]);
    }

    public function test_pimpinan_tanpa_hak_input_tetap_bisa_membuka_formulir_entri(): void
    {
        $bidang = $this->buatBidangPpm();
        $pimpinan = $this->createUserWithRole('Pimpinan');
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 30,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        Livewire::actingAs($pimpinan)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Lihat')
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->assertSet('capaian_kinerja_ra', '30.00')
            ->assertHasNoErrors();
    }

    public function test_metadata_diwarisi_dari_induk_jadi_capaian_node_yang_diinput(): void
    {
        $this->seed(IndikatorRenstraSeeder::class);
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        $metadata = IndikatorRenstra::where('kode_indikator', 'RENSTRA-2025-04')->firstOrFail();
        $parent->update(['indikator_renstra_id' => $metadata->id, 'metadata_mapping_source' => 'manual']);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('metadataInherited', true)
            ->set('metadataOperands.numerator', '7')
            ->set('metadataOperands.denominator', '8')
            ->set('metadataTarget', '100')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_indikator_renstra', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_formula' => 87.5,
            'capaian_terpakai' => 87.5,
        ]);
        // Hasil rumus metadata menjadi capaian resmi triwulan tersebut.
        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 87.5,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('87,50', false);
    }

    public function test_formulir_entri_membandingkan_capaian_dengan_rencana_awal(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        $node->update([
            'target_indikator' => '80',
            'target_tw1' => 20,
            'target_tw2' => 40,
            'anggaran_rp' => 50000000,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSee('Rencana Awal vs Realisasi', false)
            ->assertSee('Rencana Aksi Utama')
            ->set('capaian_tw_1', '35')
            ->assertSet('capaian_tw_1', '35')
            ->assertSee('175,00%', false)
            ->assertSee('+15,00', false);
    }

    public function test_admin_tanpa_mode_edit_tetap_bisa_membuka_formulir_entri(): void
    {
        $bidang = $this->buatBidangPpm();
        $admin = $this->createUserWithRole('Admin Perencana');
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        session(['edit_mode' => false]);

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('openInputRA', false)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->assertSee('Mode lihat')
            ->assertDontSee('Simpan Data');
    }

    public function test_formulir_entri_menonaktifkan_semua_input_pada_mode_lihat(): void
    {
        $bidang = $this->buatBidangPpm();
        $pimpinan = $this->createUserWithRole('Pimpinan');
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);

        $html = Livewire::actingAs($pimpinan)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->html();

        $formHtml = Str::between($html, '<form wire:submit="saveInputRA"', '</form>');

        $this->assertSame(0, preg_match_all('/<(?:input|textarea|select)(?![^>]*\bdisabled\b)/', $formHtml));
    }

    public function test_entri_tidak_menimpa_capaian_triwulan_yang_terkunci(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        PeriodLock::create(['tahun' => 2026, 'triwulan' => 1, 'is_locked' => true]);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 99,
            'status' => MonitoringRencanaAksi::STATUS_DISETUJUI,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 2)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '20')
            ->set('capaian_tw_1', '55')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 99,
            'status' => MonitoringRencanaAksi::STATUS_DISETUJUI,
        ]);
    }

    public function test_mengosongkan_capaian_triwulan_lain_ikut_tersimpan(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $parent = $this->createRencanaAksiNode(RencanaAksi::JENIS_SUB_KEGIATAN, bidang: $bidang);
        $node = $this->createRencanaAksiNode(RencanaAksi::JENIS_RENCANA_AKSI, $parent->id, $bidang);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 3,
            'capaian_kinerja' => 77,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 2)
            ->call('openInputRA', $node->id)
            ->assertSet('capaian_tw_3', '77.00')
            ->set('capaian_tw_3', '')
            ->set('capaian_kinerja_ra', '30')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 3,
            'capaian_kinerja' => null,
        ]);
    }

    public function test_satu_metadata_tidak_dapat_dipetakan_ke_dua_sub_kegiatan(): void
    {
        $this->seed(IndikatorRenstraSeeder::class);
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $metadata = IndikatorRenstra::where('kode_indikator', 'RENSTRA-2025-04')->firstOrFail();
        $firstNode = $this->createRencanaAksiNode(bidang: $bidang);
        $secondNode = $this->createRencanaAksiNode(bidang: $bidang);
        $firstNode->update(['indikator_renstra_id' => $metadata->id, 'metadata_mapping_source' => 'manual']);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $secondNode->id)
            ->set('metadataMappingMode', 'manual')
            ->set('metadataRenstraId', $metadata->id)
            ->set('metadataOperands.numerator', '9')
            ->set('metadataOperands.denominator', '10')
            ->call('saveInputRA')
            ->assertHasErrors(['metadataRenstraId']);
    }

    public function test_operator_bisa_simpan_draft_capaian_checkbox_dan_evaluasi(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->assertSet('activeRAId', $node->id)
            ->set('capaian_kinerja_ra', '85.50')
            ->set('realisasi_bulan_1', true)
            ->set('realisasi_bulan_2', true)
            ->set('realisasi_bulan_3', true)
            ->set('catatan_evaluasi', 'Penyusunan berjalan tepat waktu.')
            ->set('rekomendasi_ra', 'Pertahankan koordinasi.')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('realisasi_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
        ]);

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'triwulan' => 1,
            'capaian_kinerja' => 85.50,
            'status' => 'draft',
        ]);

        $monitoring = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)->first();
        $this->assertEquals('Penyusunan berjalan tepat waktu.', $monitoring->catatan_evaluasi);
        $this->assertEquals('Pertahankan koordinasi.', $monitoring->rekomendasi);
    }

    public function test_perhitungan_persentase_berjalan_dan_akumulasi_capaian_tepat(): void
    {
        $svc = app(MonitoringRencanaAksiService::class);

        // Buat node dengan jadwal Jan-Mar (triwulan 1)
        $node = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Rencana Aksi Persentase Test',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'penanggung_jawab' => 'Kepala Badan',
        ]);

        // Realisasi: Jan & Mar tercentang (2 dari 3 rencana) => 66.67%
        $realisasi = RealisasiRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'realisasi_bulan' => [true, false, true, false, false, false, false, false, false, false, false, false],
        ]);

        $persentase = $svc->persentaseBerjalan($node, $realisasi, 1);
        $this->assertEqualsWithDelta(66.67, $persentase, 0.01);

        // Monitoring TW1: capaian 80%
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 80.00,
            'status' => 'draft',
        ]);

        $akumulasi = $svc->akumulasiCapaian($node, 1);
        $this->assertEqualsWithDelta(80.0, $akumulasi, 0.01);
    }

    public function test_periode_dikunci_menolak_input_dan_pengiriman(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');
        $node = $this->createRencanaAksiNode();

        PeriodLock::create([
            'tahun' => 2026,
            'triwulan' => 1,
            'is_locked' => true,
            'locked_by' => $operator->id,
            'locked_at' => now(),
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertDispatched('notify', message: 'Periode triwulan ini telah dikunci. Input ditolak.', type: 'error');
    }

    public function test_operator_bisa_menyimpan_tanpa_verifikasi_tambahan(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '75.00')
            ->set('realisasi_bulan_1', true)
            ->set('realisasi_bulan_2', true)
            ->call('saveInputRA')
            ->assertHasNoErrors()
            ->assertSee('Tersimpan')
            ->assertDontSee('Verifikasi');

        $monitoring = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)->firstOrFail();
        $this->assertSame(MonitoringRencanaAksi::STATUS_TERSIMPAN, $monitoring->status);
        $this->assertNull($monitoring->verified_by);
        $this->assertNull($monitoring->verified_at);
        $this->assertNull($monitoring->catatan_verifikator);
    }

    public function test_data_legacy_menunggu_verifikasi_dinormalkan_tersaat_disimpan(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);
        $monitoring = MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 50.00,
            'status' => MonitoringRencanaAksi::STATUS_MENUNGGU,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '80.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertSame(MonitoringRencanaAksi::STATUS_TERSIMPAN, $monitoring->refresh()->status);
    }

    public function test_operator_bisa_input_lagi_setelah_revisi(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        // Buat monitoring dalam status revisi
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 40.00,
            'status' => MonitoringRencanaAksi::STATUS_REVISI,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->set('capaian_kinerja_ra', '65.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $monitoring = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)->first();
        $this->assertEquals('draft', $monitoring->status);
        $this->assertEquals(65.00, (float) $monitoring->capaian_kinerja);
    }

    public function test_hapus_rencana_aksi_cascade_hapus_monitoring_dan_realisasi(): void
    {
        $node = $this->createRencanaAksiNode();

        RealisasiRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'realisasi_bulan' => [true, true, false, false, false, false, false, false, false, false, false, false],
        ]);

        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 90.00,
            'status' => 'draft',
        ]);

        $this->assertDatabaseCount('realisasi_rencana_aksi', 1);
        $this->assertDatabaseCount('monitoring_rencana_aksi', 1);

        $node->delete();

        $this->assertDatabaseCount('realisasi_rencana_aksi', 0);
        $this->assertDatabaseCount('monitoring_rencana_aksi', 0);
    }

    public function test_operator_bisa_input_capaian_kinerja_empat_triwulan_dan_checkbox_dua_macam(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 2)
            ->call('openInputRA', $node->id)
            ->assertSet('showFormRA', true)
            ->assertSee('Target Capaian Kinerja (4 Bagian / Triwulan)')
            ->assertSee('Realisasi Pelaksanaan (Checkbox 12 Bulan)')
            ->assertSee('TW I')
            ->assertSee('TW II')
            ->assertSee('TW III')
            ->assertSee('TW IV')
            ->set('capaian_tw_1', '25.00')
            ->set('capaian_tw_2', '50.00')
            ->set('realisasi_bulan_1', true)
            ->set('realisasi_bulan_2', true)
            ->set('realisasi_bulan_4', true)
            ->set('catatan_evaluasi', 'Monev TW 2 berjalan baik.')
            ->call('saveInputRA')
            ->assertHasNoErrors()
            ->assertSet('showFormRA', false);

        // Monitoring TW 2 (aktif) tersimpan
        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'triwulan' => 2,
            'capaian_kinerja' => 50.00,
            'catatan_evaluasi' => 'Monev TW 2 berjalan baik.',
        ]);

        // Monitoring TW 1 juga tersimpan dari input 4-bagian
        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'triwulan' => 1,
            'capaian_kinerja' => 25.00,
        ]);

        // Realisasi bulan tersimpan
        $realisasi = RealisasiRencanaAksi::where('rencana_aksi_id', $node->id)->first();
        $this->assertNotNull($realisasi);
        $norm = $realisasi->realisasiBulanNormalized();
        $this->assertTrue($norm[0]); // Bulan 1 (Jan)
        $this->assertTrue($norm[1]); // Bulan 2 (Feb)
        $this->assertFalse($norm[2]); // Bulan 3 (Mar)
        $this->assertTrue($norm[3]); // Bulan 4 (Apr)
    }

    public function test_monev_triwulanan_menampilkan_anggaran_dan_capaian_keuangan_dari_rencana_aksi(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');

        $subkeg = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Pengembangan Data',
            'anggaran_rp' => 100000000,
            'penanggung_jawab' => 'Kabid Rendalev',
        ]);

        $ra = RencanaAksi::create([
            'parent_id' => $subkeg->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Penyusunan Publikasi Statistik',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
            'anggaran_rp' => 0,
            'penanggung_jawab' => 'Kabid Rendalev',
        ]);

        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $ra->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'status' => 'draft',
            'capaian_kinerja' => 50.0,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Anggaran & Capaian', false)
            ->assertSee('100.000.000')
            ->assertSee('50.000.000')
            ->call('openInputRA', $ra->id)
            ->assertSee('Target Anggaran:')
            ->assertSee('Capaian Berhasil:');
    }

    public function test_monev_bisa_filter_berdasarkan_penanggung_jawab(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');

        foreach (['Aktivitas PJ PPM' => 'Kabid PPM', 'Aktivitas PJ Rendalev' => 'Kabid Rendalev'] as $nama => $pj) {
            RencanaAksi::create([
                'tahun' => 2026,
                'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
                'nama' => $nama,
                'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
                'penanggung_jawab' => $pj,
            ]);
        }

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Aktivitas PJ PPM')
            ->assertSee('Aktivitas PJ Rendalev')
            ->set('filterPJ', 'Kabid PPM')
            ->assertSee('Aktivitas PJ PPM')
            ->assertDontSee('Aktivitas PJ Rendalev')
            ->set('filterPJ', '')
            ->assertSee('Aktivitas PJ PPM')
            ->assertSee('Aktivitas PJ Rendalev');
    }

    public function test_monev_bisa_mengurutkan_berdasarkan_capaian_dan_arahnya_bisa_dibalik(): void
    {
        $operator = $this->createUserWithRole('Operator Bidang');

        foreach ([['Aktivitas Capaian Rendah', 30.0], ['Aktivitas Capaian Tinggi', 80.0]] as [$nama, $capaian]) {
            $node = RencanaAksi::create([
                'tahun' => 2026,
                'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
                'nama' => $nama,
                'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
                'penanggung_jawab' => 'Kepala Badan',
            ]);

            MonitoringRencanaAksi::create([
                'rencana_aksi_id' => $node->id,
                'tahun' => 2026,
                'triwulan' => 1,
                'status' => 'draft',
                'capaian_kinerja' => $capaian,
            ]);
        }

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('setSort', 'capaian')
            ->assertSeeInOrder(['Aktivitas Capaian Tinggi', 'Aktivitas Capaian Rendah'])
            ->call('setSort', 'capaian')
            ->assertSeeInOrder(['Aktivitas Capaian Rendah', 'Aktivitas Capaian Tinggi']);
    }

    public function test_tabel_menampilkan_capaian_terbaru_setelah_draft_disimpan(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '85.50')
            ->call('saveInputRA')
            ->assertHasNoErrors()
            ->assertSee('85,50');
    }

    public function test_admin_tidak_melihat_aksi_verifikasi_dari_halaman_monev(): void
    {
        $admin = $this->createUserWithRole('Admin Perencana');
        $node = $this->createRencanaAksiNode();
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 75.00,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertDontSee('Setujui')
            ->assertDontSee('Verifikasi Realisasi')
            ->assertSee('Tersimpan');
    }

    public function test_alur_verifikasi_tidak_tersedia_dalam_mode_edit_dan_lihat(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 75.00,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertDontSee('Setujui')
            ->assertDontSee('Kirim Verifikasi');

        session(['edit_mode' => false]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertDontSee('Setujui')
            ->assertDontSee('Kirim Verifikasi');
    }

    public function test_operator_dapat_memperbarui_data_yang_sudah_tersimpan(): void
    {
        $bidang = $this->buatBidangPpm();
        $operator = $this->createUserWithRole('Operator Bidang', $bidang);
        $node = $this->createRencanaAksiNode(bidang: $bidang);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '70.00')
            ->call('saveInputRA')
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '80.00')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $monitoring = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)->firstOrFail();
        $this->assertSame(MonitoringRencanaAksi::STATUS_TERSIMPAN, $monitoring->status);
        $this->assertSame(80.0, (float) $monitoring->capaian_kinerja);
    }

    public function test_status_legacy_disetujui_ditampilkan_sebagai_tersimpan(): void
    {
        $admin = $this->createUserWithRole('Admin Perencana');
        $node = $this->createRencanaAksiNode();
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 75.00,
            'status' => MonitoringRencanaAksi::STATUS_DISETUJUI,
        ]);

        Livewire::actingAs($admin)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Tersimpan')
            ->assertDontSee('Disetujui');
    }
}
