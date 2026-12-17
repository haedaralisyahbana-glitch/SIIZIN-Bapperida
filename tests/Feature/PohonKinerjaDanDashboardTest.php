<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Livewire\Monev\Index as MonevIndex;
use App\Livewire\PohonKinerja\Index as PohonKinerjaIndex;
use App\Models\Bidang;
use App\Models\MonitoringRencanaAksi;
use App\Models\PohonKinerja;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PohonKinerjaDanDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_pohon_kinerja_generates_kode_sipd_berjenjang_dan_penanggung_jawab_bidang(): void
    {
        $bidang = Bidang::create([
            'nama' => 'Bidang Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah',
            'kode' => 'PPEPD',
        ]);

        // 1. Root Sasaran: Menghasilkan 5.01
        $sasaran = PohonKinerja::create([
            'deskripsi' => 'Meningkatkan Tata Kelola Pemerintahan dan Kualitas Perencanaan',
            'jenis_sasaran' => 'Sasaran',
            'tahun' => 2026,
            'bidang_id' => $bidang->id,
        ]);

        $this->assertEquals('5.01', $sasaran->kode_unik);
        $this->assertEquals($bidang->nama, $sasaran->penanggung_jawab_label);

        // 2. Program di bawah Sasaran: Menghasilkan 5.01.01
        $program = PohonKinerja::create([
            'parent_id' => $sasaran->id,
            'deskripsi' => 'Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah',
            'jenis_sasaran' => 'Program',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
        ]);

        $this->assertEquals('5.01.01', $program->kode_unik);
        $this->assertEquals($bidang->nama, $program->penanggung_jawab_label);

        // 3. Kegiatan di bawah Program: Menghasilkan 5.01.01.2.01
        $kegiatan = PohonKinerja::create([
            'parent_id' => $program->id,
            'deskripsi' => 'Penyusunan Perencanaan dan Pendanaan Pembangunan Daerah',
            'jenis_sasaran' => 'Kegiatan',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
        ]);

        $this->assertEquals('5.01.01.2.01', $kegiatan->kode_unik);
        $this->assertTrue($kegiatan->isKegiatan());

        // 4. Sub Kegiatan di bawah Kegiatan: Menghasilkan 5.01.01.2.01.0001
        $subKegiatan = PohonKinerja::create([
            'parent_id' => $kegiatan->id,
            'deskripsi' => 'Koordinasi dan Fasilitasi Penyusunan Dokumen Renja Perangkat Daerah',
            'jenis_sasaran' => 'Sub Kegiatan',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
        ]);

        $this->assertEquals('5.01.01.2.01.0001', $subKegiatan->kode_unik);
        $this->assertTrue($subKegiatan->isSubKegiatan());

        // 5. Input Manual Kode Tetap Dipertahankan
        $manualSubKegiatan = PohonKinerja::create([
            'parent_id' => $kegiatan->id,
            'deskripsi' => 'Monitoring dan Evaluasi Pelaksanaan Dokumen Perencanaan Daerah',
            'jenis_sasaran' => 'Sub Kegiatan',
            'kode_unik' => '5.01.01.2.01.0099',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
        ]);

        $this->assertEquals('5.01.01.2.01.0099', $manualSubKegiatan->kode_unik);
    }

    public function test_livewire_pohon_kinerja_validasi_parent_wajib_kegiatan_dan_subkegiatan(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');
        session(['edit_mode' => true]);

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);

        $sasaran = PohonKinerja::create([
            'deskripsi' => 'Sasaran Pendidikan Berkualitas',
            'jenis_sasaran' => 'Sasaran',
            'tahun' => 2026,
            'bidang_id' => $bidang->id,
        ]);

        $program = PohonKinerja::create([
            'parent_id' => $sasaran->id,
            'deskripsi' => 'Program Pengelolaan Pendidikan',
            'jenis_sasaran' => 'Program',
            'tahun' => 2026,
            'bidang_id' => $bidang->id,
        ]);

        // Coba simpan Kegiatan tanpa parent Program (memilih parent Sasaran) -> Harus Gagal
        Livewire::actingAs($user)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Kegiatan')
            ->set('parent_id', $sasaran->id)
            ->set('deskripsi', 'Kegiatan Pembangunan Sekolah')
            ->set('bidang_id', $bidang->id)
            ->call('save')
            ->assertHasErrors(['parent_id']);

        // Simpan Kegiatan dengan parent Program yang valid -> Berhasil
        Livewire::actingAs($user)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Kegiatan')
            ->set('parent_id', $program->id)
            ->set('deskripsi', 'Kegiatan Pembangunan Sekolah')
            ->set('bidang_id', $bidang->id)
            ->call('save')
            ->assertHasNoErrors();

        $kegiatan = PohonKinerja::where('deskripsi', 'Kegiatan Pembangunan Sekolah')->firstOrFail();
        $this->assertEquals('5.01.01.2.01', $kegiatan->kode_unik);

        // Coba simpan Sub Kegiatan dengan parent Program -> Harus Gagal
        Livewire::actingAs($user)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Sub Kegiatan')
            ->set('parent_id', $program->id)
            ->set('deskripsi', 'Sub Kegiatan Pembangunan RKB')
            ->set('bidang_id', $bidang->id)
            ->call('save')
            ->assertHasErrors(['parent_id']);

        // Simpan Sub Kegiatan dengan parent Kegiatan yang valid -> Berhasil
        Livewire::actingAs($user)
            ->test(PohonKinerjaIndex::class)
            ->call('openCreate')
            ->set('jenis_sasaran', 'Sub Kegiatan')
            ->set('parent_id', $kegiatan->id)
            ->set('deskripsi', 'Sub Kegiatan Pembangunan RKB')
            ->set('bidang_id', $bidang->id)
            ->call('save')
            ->assertHasNoErrors();

        $sub = PohonKinerja::where('deskripsi', 'Sub Kegiatan Pembangunan RKB')->firstOrFail();
        $this->assertEquals('5.01.01.2.01.0001', $sub->kode_unik);
        $this->assertEquals($bidang->id, $sub->bidang_id);
    }

    public function test_dashboard_operasional_bisa_diakses(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);

        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Koordinasi dan Fasilitasi Perencanaan Daerah',
            'anggaran_rp' => 100000000,
            'penanggung_jawab' => 'PPM',
        ]);

        RealisasiRencanaAksi::factory()->create(['rencana_aksi_id' => $subKegiatan->id]);
        MonitoringRencanaAksi::factory()->create([
            'rencana_aksi_id' => $subKegiatan->id,
            'triwulan' => 2,
            'capaian_kinerja' => 85.00,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Monitoring Operasional');
        $response->assertSee('Status Entri Rencana Aksi');
        $response->assertSee('Matriks Progres Rencana Aksi');
        $response->assertSee('Koordinasi dan Fasilitasi Perencanaan Daerah');
        $response->assertSee('Draft Bidang');
        $response->assertDontSee('Matriks Progres Target IKU');
    }

    public function test_dashboard_menghitung_rencana_aksi_bukan_hanya_sub_kegiatan(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Induk',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);

        foreach (['Rencana Aksi Satu', 'Rencana Aksi Dua', 'Rencana Aksi Tiga'] as $nama) {
            RencanaAksi::factory()->jadwal()->create([
                'parent_id' => $subKegiatan->id,
                'nama' => $nama,
                'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
                'anggaran_rp' => 0,
                'bidang_id' => $bidang->id,
            ]);
        }

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->assertSet('tahun', 2026)
            ->assertSee('Rencana Aksi Satu')
            ->assertSee('Rencana Aksi Dua')
            ->assertSee('Rencana Aksi Tiga')
            ->assertSeeHtml('data-monev-row=');

        $kinerja = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->instance()
            ->ringkasanKinerja();

        $this->assertSame(3, $kinerja['jumlah_ra']);
    }

    public function test_serapan_anggaran_memakai_realisasi_riil_bukan_performa_kinerja(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $node = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Serapan',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);

        MonitoringRencanaAksi::factory()->create([
            'rencana_aksi_id' => $node->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 50.00,
            'realisasi_anggaran' => 20000000,
        ]);

        $ringkasan = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->instance()
            ->ringkasanAnggaran();

        $this->assertEqualsWithDelta(100000000.0, $ringkasan['total_anggaran'], 0.01);
        $this->assertEqualsWithDelta(20000000.0, $ringkasan['total_realisasi'], 0.01);
        $this->assertEqualsWithDelta(20.0, $ringkasan['persen_serapan'], 0.01);
    }

    public function test_pagu_sub_kegiatan_tidak_dihitung_berulang_antar_rencana_aksi(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Pagi',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);

        foreach (['Rencana Aksi A', 'Rencana Aksi B', 'Rencana Aksi C'] as $nama) {
            RencanaAksi::factory()->jadwal()->create([
                'parent_id' => $subKegiatan->id,
                'nama' => $nama,
                'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
                'anggaran_rp' => 0,
                'bidang_id' => $bidang->id,
            ]);
        }

        $ringkasan = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->instance()
            ->ringkasanAnggaran();

        $this->assertEqualsWithDelta(100000000.0, $ringkasan['total_anggaran'], 0.01);
    }

    public function test_monev_dan_dashboard_memakai_pagu_yang_sama(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Konsisten',
            'anggaran_rp' => 250000000,
            'bidang_id' => $bidang->id,
        ]);

        foreach (['Rencana Aksi X', 'Rencana Aksi Y'] as $nama) {
            RencanaAksi::factory()->jadwal()->create([
                'parent_id' => $subKegiatan->id,
                'nama' => $nama,
                'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
                'anggaran_rp' => 0,
                'bidang_id' => $bidang->id,
            ]);
        }

        $dashboard = Livewire::actingAs($user)->test(Dashboard::class)->set('triwulan', 1);
        $monev = Livewire::actingAs($user)->test(MonevIndex::class)->set('triwulan', 1);

        $this->assertEqualsWithDelta(
            $dashboard->instance()->ringkasanAnggaran()['total_anggaran'],
            $monev->instance()->ringkasanKeuangan()['total_anggaran'],
            0.01
        );
    }

    public function test_status_per_bidang_menghitung_rencana_aksi_dan_kolom_anggaran(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Status',
            'anggaran_rp' => 400000000,
            'bidang_id' => $bidang->id,
        ]);

        $terentri = RencanaAksi::factory()->jadwal()->create([
            'parent_id' => $subKegiatan->id,
            'nama' => 'RA Sudah Entri',
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'anggaran_rp' => 0,
            'bidang_id' => $bidang->id,
        ]);
        $belum = RencanaAksi::factory()->jadwal()->create([
            'parent_id' => $subKegiatan->id,
            'nama' => 'RA Belum Entri',
            'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
            'anggaran_rp' => 0,
            'bidang_id' => $bidang->id,
        ]);

        MonitoringRencanaAksi::factory()->create([
            'rencana_aksi_id' => $terentri->id,
            'tahun' => 2026,
            'triwulan' => 1,
            'capaian_kinerja' => 100.00,
            'realisasi_anggaran' => 200000000,
        ]);

        $status = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->instance()
            ->statusEntriRencanaAksi();

        $baris = $status->firstWhere('kode', 'PPM');

        $this->assertNotNull($baris);
        $this->assertSame(2, $baris['total_ra']);
        $this->assertSame(1, $baris['terentri']);
        $this->assertSame(1, $baris['belum_entri']);
        $this->assertEqualsWithDelta(400000000.0, $baris['pagu'], 0.01);
        $this->assertEqualsWithDelta(200000000.0, $baris['realisasi'], 0.01);
        $this->assertEqualsWithDelta(50.0, $baris['persen_serapan'], 0.01);
    }

    public function test_matriks_dashboard_minimize_otomatis_dan_bisa_dibuka(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $node = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Minimize',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);

        $html = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->assertSee('Matriks Progres Rencana Aksi')
            ->assertSee('Buka Semua')
            ->assertSee('Status Entri Rencana Aksi per Bidang')
            ->assertSee('Sub Kegiatan Minimize')
            ->html();

        $this->assertStringContainsString('data-monev-row="'.$node->id.'-sk"', $html);
        $this->assertStringContainsString('x-on:click="toggle(\''.$node->id.'-sk\')"', $html);
        $this->assertStringContainsString('<template x-if="isOpen(\''.$node->id.'-sk\')">', $html);
        $this->assertStringContainsString('x-on:click="openAll()"', $html);
        $this->assertStringContainsString('x-on:click="closeAll()"', $html);
    }

    public function test_klasifikasi_capaian_normal_dan_positive_terpisah_di_peringatan_dini(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin Perencana');

        $bidang = Bidang::create(['nama' => 'Bidang PPM', 'kode' => 'PPM']);
        $subKegiatan = RencanaAksi::factory()->jadwal()->create([
            'nama' => 'Sub Kegiatan Klasifikasi',
            'anggaran_rp' => 100000000,
            'bidang_id' => $bidang->id,
        ]);

        foreach (['RA Normal' => 85.00, 'RA Positive' => 120.00] as $nama => $capaian) {
            $ra = RencanaAksi::factory()->jadwal()->create([
                'parent_id' => $subKegiatan->id,
                'nama' => $nama,
                'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
                'anggaran_rp' => 0,
                'bidang_id' => $bidang->id,
            ]);

            MonitoringRencanaAksi::factory()->create([
                'rencana_aksi_id' => $ra->id,
                'tahun' => 2026,
                'triwulan' => 1,
                'capaian_kinerja' => $capaian,
            ]);
        }

        $warnings = Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->set('triwulan', 1)
            ->instance()
            ->earlyWarnings();

        $this->assertSame(1, $warnings['normal']);
        $this->assertSame(1, $warnings['positive']);
        $this->assertSame(0, $warnings['critical']);
    }

    public function test_dashboard_eksekutif_dialihkan_ke_dashboard_biasa(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $pimpinan = User::factory()->create();
        $pimpinan->assignRole('Pimpinan');

        $response = $this->actingAs($pimpinan)->get(route('dashboard.eksekutif'));

        $response->assertRedirect(route('dashboard'));
    }
}
