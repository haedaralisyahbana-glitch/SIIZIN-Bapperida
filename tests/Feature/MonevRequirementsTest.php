<?php

namespace Tests\Feature;

use App\Livewire\Monev\Index as MonevIndex;
use App\Livewire\PohonKinerja\Index as PohonKinerjaIndex;
use App\Livewire\RencanaAksi\Index as RencanaAksiIndex;
use App\Livewire\RencanaAksiPerubahan\Index;
use App\Models\Bidang;
use App\Models\MonitoringRencanaAksi;
use App\Models\PohonKinerja;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPerubahan;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MonevRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_verifikasi_realisasi_route_dan_navigasi_tidak_tersedia(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->assertDatabaseMissing('permissions', [
            'name' => 'monev.verify',
            'guard_name' => 'web',
        ]);
        $this->assertFileDoesNotExist(app_path('Livewire/Monev/Verifikasi.php'));
        $this->assertFileDoesNotExist(resource_path('views/livewire/monev/verifikasi.blade.php'));

        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        $this->actingAs($admin)
            ->get('/monev/verifikasi')
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('monev.index'))
            ->assertOk()
            ->assertDontSee('Verifikasi Realisasi');
    }

    public function test_pohon_kinerja_mengwajibkan_urutan_tujuan_sasaran_program_kegiatan_sub_kegiatan(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);

        Livewire::actingAs($admin)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Sasaran')
            ->set('deskripsi', 'Sasaran tanpa induk')
            ->set('bidang_id', $bidang->id)
            ->set('selected_bidang_ids', [$bidang->id])
            ->call('save')
            ->assertHasErrors(['parent_id']);

        Livewire::actingAs($admin)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Tujuan')
            ->set('deskripsi', 'Tujuan utama')
            ->set('bidang_id', $bidang->id)
            ->set('selected_bidang_ids', [$bidang->id])
            ->call('save')
            ->assertHasNoErrors();

        $tujuan = PohonKinerja::where('deskripsi', 'Tujuan utama')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Sasaran')
            ->set('parent_id', $tujuan->id)
            ->set('deskripsi', 'Sasaran utama')
            ->set('bidang_id', $bidang->id)
            ->set('selected_bidang_ids', [$bidang->id])
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_form_rencana_aksi_wajib_memuat_anggaran_target_tahunan_dan_jadwal_triwulanan(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);

        $parent = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Acuan',
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);

        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('jenis', RencanaAksi::JENIS_RENCANA_AKSI)
            ->set('parent_id', $parent->id)
            ->set('nama', 'Rencana Aksi wajib lengkap')
            ->call('save')
            ->assertHasErrors(['target_indikator', 'anggaran_rp', 'target_tw1', 'target_tw2', 'target_tw3', 'target_tw4', 'jadwal_bulan']);

        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('jenis', RencanaAksi::JENIS_RENCANA_AKSI)
            ->set('parent_id', $parent->id)
            ->set('nama', 'Rencana Aksi lengkap')
            ->set('target_indikator', '100 persen')
            ->set('anggaran_rp', '100000000')
            ->set('target_tw1', '25')
            ->set('target_tw2', '50')
            ->set('target_tw3', '75')
            ->set('target_tw4', '100')
            ->set('jadwal_bulan', [true, true, true, false, false, false, false, false, false, false, false, false])
            ->call('save')
            ->assertHasNoErrors();
    }

    public function test_monev_menggunakan_baseline_perubahan_dan_menampilkan_status_tersimpan(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);
        $operator = User::factory()->create(['bidang_id' => $bidang->id]);
        $operator->assignRole('Operator Bidang');

        $parent = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Baseline',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);
        $node = RencanaAksi::create([
            'parent_id' => $parent->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'nama' => 'Rencana Aksi Baseline',
            'target_indikator' => '80',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);
        RencanaAksiPerubahan::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'jenis' => RencanaAksiPerubahan::JENIS_RENCANA_AKSI,
            'nama' => 'Rencana Aksi Revisi',
            'target_indikator' => '95',
            'target_tw1' => 30,
            'target_tw2' => 60,
            'target_tw3' => 80,
            'target_tw4' => 95,
            'anggaran_rp' => 200000000,
            'jadwal_bulan' => [true, true, true, true, false, false, false, false, false, false, false, false],
        ]);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 60,
            'realisasi_anggaran' => 120000000,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Rencana Aksi Revisi')
            ->assertSee('Rencana Aksi Perubahan')
            ->assertSee('95')
            ->assertSee('200.000.000')
            ->assertSee('Tersimpan');
    }

    public function test_daftar_rencana_aksi_default_minimaze_dan_rincian_hanya_dirender_saat_dibuka(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);
        $operator = User::factory()->create(['bidang_id' => $bidang->id]);
        $operator->assignRole('Operator Bidang');

        $parent = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Minimalis',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, true, false, false, false, false, false, false, false, false],
        ]);
        $node = RencanaAksi::create([
            'parent_id' => $parent->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'nama' => 'Rencana Aksi Minimalis',
            'target_indikator' => '75',
            'anggaran_rp' => 40000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, true, false, false, false, false, false, false, false, false],
        ]);
        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 50,
            'realisasi_anggaran' => 20000000,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        $html = Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->assertSee('Rencana Aksi Minimalis')
            ->assertSee('Induk: Sub Kegiatan Minimalis')
            ->assertSee('Capaian RA')
            ->assertSee('Capaian SK')
            ->assertSee('Anggaran')
            ->assertSee('Buka Semua (1)')
            ->assertSee('Tutup Semua')
            ->assertSee('Lihat Detail')
            ->html();

        $this->assertStringContainsString('data-ra-key="'.$node->id.'"', $html);
        $this->assertStringContainsString('x-on:click="toggle('.$node->id.')"', $html);
        $this->assertStringContainsString('x-text="isOpen('.$node->id.') ? \'Tutup Detail\' : \'Lihat Detail\'"', $html);
        $this->assertStringContainsString('x-on:click="openAll()"', $html);
        $this->assertStringContainsString('x-on:click="closeAll()"', $html);
        $this->assertStringContainsString('<template x-if="isOpen('.$node->id.')">', $html);
        $this->assertStringContainsString('Progres &amp; Baseline', $html);
        $this->assertStringContainsString('% Fisik Berjalan', $html);
        $this->assertStringContainsString('Target Acuan Admin', $html);
    }

    public function test_generate_perubahan_mengaitkan_node_ke_rencana_aksi_utama(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);

        $mainSub = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Perubahan',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);
        $mainNode = RencanaAksi::create([
            'parent_id' => $mainSub->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'nama' => 'Aksi Utama',
            'target_indikator' => '100',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);

        Livewire::actingAs($admin)
            ->test(Index::class)
            ->call('generateDariRencanaAksi')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('rencana_aksi_perubahan', [
            'rencana_aksi_id' => $mainNode->id,
            'nama' => 'Aksi Utama',
        ]);
    }

    public function test_generate_perubahan_memakai_nilai_revisi_yang_sudah_diubah(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);

        $mainSub = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Sub Kegiatan Revisi',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);
        $mainNode = RencanaAksi::create([
            'parent_id' => $mainSub->id,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'nama' => 'Aksi Direvisi',
            'satuan' => 'Laporan',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);
        $mainNode->perubahan()->create([
            'tahun' => 2026,
            'jenis' => RencanaAksiPerubahan::JENIS_RENCANA_AKSI,
            'nama' => 'Aksi Utama',
            'satuan' => 'Dokumen',
            'anggaran_rp' => 50000000,
        ]);

        Livewire::actingAs($admin)
            ->test(Index::class)
            ->call('generateDariRencanaAksi')
            ->assertHasNoErrors();

        $node = RencanaAksiPerubahan::where('rencana_aksi_id', $mainNode->id)->firstOrFail();

        $this->assertSame('Aksi Utama', $node->nama);
        $this->assertSame('Dokumen', $node->satuan);
        $this->assertSame(50000000.0, (float) $node->anggaran_rp);
    }

    public function test_bidang_menyimpan_realisasi_anggaran(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);
        $operator = User::factory()->create(['bidang_id' => $bidang->id]);
        $operator->assignRole('Operator Bidang');
        $node = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Aktivitas Anggaran',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);

        Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->set('capaian_kinerja_ra', '60')
            ->set('realisasi_anggaran', '45000000')
            ->call('saveInputRA')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('monitoring_rencana_aksi', [
            'rencana_aksi_id' => $node->id,
            'triwulan' => 1,
            'realisasi_anggaran' => 45000000,
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);
    }

    /**
     * Livewire hanya memmorph elemen root pertama dari response. Bila view
     * Monev punya root kedua (modal entri), modal dibuang diam-diam sehingga
     * tombol Entri tidak bereaksi di browser.
     */
    public function test_view_monev_memakai_satu_root_element_saat_modal_entri_terbuka(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $bidang = Bidang::create(['nama' => 'Bidang Perencanaan', 'kode' => 'PPEPD']);
        $operator = User::factory()->create(['bidang_id' => $bidang->id]);
        $operator->assignRole('Operator Bidang');
        $node = RencanaAksi::create([
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Aktivitas Anggaran',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
            'jadwal_bulan' => [true, true, true, false, false, false, false, false, false, false, false, false],
        ]);

        $html = Livewire::actingAs($operator)
            ->test(MonevIndex::class)
            ->set('triwulan', 1)
            ->call('openInputRA', $node->id)
            ->html();

        $this->assertStringContainsString('Entri Monitoring Rencana Aksi', $html);
        $this->assertCount(1, $this->topLevelElements($html));
    }

    /**
     * @return array<int, string>
     */
    protected function topLevelElements(string $html): array
    {
        $dom = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $dom->getElementsByTagName('body')->item(0);

        $tags = [];
        foreach ($body?->childNodes ?? [] as $child) {
            if ($child instanceof \DOMElement) {
                $tags[] = $child->nodeName;
            }
        }

        return $tags;
    }
}
