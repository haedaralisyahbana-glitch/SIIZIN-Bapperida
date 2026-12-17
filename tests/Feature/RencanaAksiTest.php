<?php

namespace Tests\Feature;

use App\Livewire\RencanaAksi\Index as RencanaAksiIndex;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use App\Models\User;
use App\Services\RencanaAksiImport;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Tests\TestCase;

class RencanaAksiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_rencana_aksi_bisa_diakses_pemilik_permission(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');

        $this->actingAs($admin)
            ->get(route('rencana-aksi.index'))
            ->assertOk()
            ->assertSee('Rencana Aksi')
            ->assertSee('Tujuan');

        $tanpaRole = User::factory()->create();

        $this->actingAs($tanpaRole)
            ->get(route('rencana-aksi.index'))
            ->assertForbidden();
    }

    public function test_crud_node_hierarki_validasi_parent_dan_jadwal(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);

        // 1. Buat Tujuan (root, tanpa parent)
        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('jenis', 'Tujuan')
            ->set('nama', 'Meningkatkan Kualitas Perencanaan')
            ->set('indikator_kinerja_utama', 'Indeks Perencanaan')
            ->set('target_tw1', '25')
            ->set('target_tw4', '100')
            ->set('anggaran_rp', '1000000')
            ->set('penanggung_jawab', 'Kepala Badan')
            ->call('save')
            ->assertHasNoErrors();

        $tujuan = RencanaAksi::where('jenis', 'Tujuan')->firstOrFail();
        $this->assertEquals(25.0, (float) $tujuan->target_tw1);
        $this->assertEquals(1000000.0, (float) $tujuan->anggaran_rp);

        // 2. Program dengan parent Tujuan -> ditolak (harus parent Sasaran)
        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('jenis', 'Program')
            ->set('parent_id', $tujuan->id)
            ->set('nama', 'Program Salah Induk')
            ->call('save')
            ->assertHasErrors(['parent_id']);

        // 3. Bangun rantai valid: Sasaran -> Program -> Kegiatan -> Sub Kegiatan
        $node = $tujuan;
        foreach (['Sasaran', 'Program', 'Kegiatan', 'Sub Kegiatan'] as $jenis) {
            Livewire::actingAs($admin)
                ->test(RencanaAksiIndex::class)
                ->set('jenis', $jenis)
                ->set('parent_id', $node->id)
                ->set('nama', 'Uraian '.$jenis)
                ->set('anggaran_rp', '500000')
                ->set('jadwal_bulan', [true, true, false, false, false, false, false, false, false, false, false, false])
                ->call('save')
                ->assertHasNoErrors();

            $node = RencanaAksi::where('nama', 'Uraian '.$jenis)->firstOrFail();
            $this->assertEquals($jenis, $node->jenis);
        }

        // 4. Jadwal 12 bulan tersimpan pada Sub Kegiatan (tingkat terakhir)
        $subKegiatan = RencanaAksi::where('nama', 'Uraian Sub Kegiatan')->firstOrFail();
        $this->assertEquals(
            [true, true, false, false, false, false, false, false, false, false, false, false],
            $subKegiatan->jadwalBulanNormalized()
        );

        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('jenis', 'Rencana Aksi')
            ->set('parent_id', $subKegiatan->id)
            ->set('nama', 'Menyusun Dokumen Renja')
            ->set('target_indikator', '2 Dokumen')
            ->set('target_tw1', '25')
            ->set('target_tw2', '50')
            ->set('target_tw3', '75')
            ->set('target_tw4', '100')
            ->set('anggaran_rp', '500000')
            ->set('jadwal_bulan', [true, true, true, false, false, false, false, false, false, false, false, false])
            ->call('save')
            ->assertHasNoErrors();

        // 6. Hapus Kegiatan -> seluruh turunannya ikut terhapus (cascade)
        $kegiatan = RencanaAksi::where('nama', 'Uraian Kegiatan')->firstOrFail();
        $idTurunan = RencanaAksi::where('parent_id', $kegiatan->id)->pluck('id');

        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->call('delete', $kegiatan->id);

        $this->assertDatabaseMissing('rencana_aksi', ['id' => $kegiatan->id]);
        foreach ($idTurunan as $id) {
            $this->assertDatabaseMissing('rencana_aksi', ['id' => $id]);
        }
    }

    public function test_simpan_pengesahan_per_tahun(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perencana');
        session(['edit_mode' => true]);

        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('pengesahan_judul', 'RENCANA AKSI TAHUN 2026')
            ->set('pengesahan_tempat', 'Slawi')
            ->set('pengesahan_tanggal', '2026-01-09')
            ->set('pengesahan_jabatan', 'Kepala Bapperida Kab. Tegal')
            ->set('pengesahan_nama', 'MUHAMMAD FARIED WAJDY, S.Sos., M.Si.')
            ->set('pengesahan_nip', '19730801 199803 1003')
            ->call('savePengesahan')
            ->assertHasNoErrors();

        $pengesahan = RencanaAksiPengesahan::where('tahun', 2026)->firstOrFail();
        $this->assertEquals('Slawi', $pengesahan->tempat);
        $this->assertEquals('2026-01-09', $pengesahan->tanggal->toDateString());
        $this->assertEquals('19730801 199803 1003', $pengesahan->nip);

        // Update harus update baris yang sama (unique per tahun), bukan menambah
        Livewire::actingAs($admin)
            ->test(RencanaAksiIndex::class)
            ->set('pengesahan_tempat', 'Dukuhturi')
            ->call('savePengesahan');

        $this->assertEquals(1, RencanaAksiPengesahan::where('tahun', 2026)->count());
        $this->assertEquals('Dukuhturi', $pengesahan->fresh()->tempat);
    }

    public function test_hierarki_berakhir_pada_rencana_aksi(): void
    {
        $this->assertSame('Sub Kegiatan', RencanaAksi::HIERARKI['Kegiatan']);
        $this->assertSame('Rencana Aksi', RencanaAksi::HIERARKI['Sub Kegiatan']);
        $this->assertArrayHasKey('Sub Kegiatan', RencanaAksi::HIERARKI);

        $rencanaAksi = RencanaAksi::factory()->jadwal()->create(['jenis' => 'Rencana Aksi', 'nama' => 'Rencana Aksi Daun']);

        $this->assertTrue($rencanaAksi->isRencanaAksi());
        $this->assertNull($rencanaAksi->jenisAnak());
        $this->assertSame(
            [true, true, true, false, false, false, false, false, false, false, false, false],
            $rencanaAksi->jadwalBulanNormalized()
        );
    }

    public function test_import_json_via_command_dengan_skema_dokumen(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $sampleJson = json_encode([
            'judul_dokumen' => 'RENCANA AKSI TAHUN 2026',
            'instansi' => 'BAPPERIDA KABUPATEN TEGAL',
            'tujuan' => [
                [
                    'nama' => 'Meningkatkan Kualitas Perencanaan',
                    'indikator_kinerja_utama' => 'Indeks Perencanaan',
                    'target' => ['tw1' => 22.58, 'tw2' => 45.15, 'tw3' => 67.73, 'tw4' => 90.30],
                    'anggaran_rp' => 300000,
                    'penanggung_jawab' => 'Kepala Badan',
                    'sasaran' => [
                        [
                            'nama' => 'Meningkatnya Kualitas Perencanaan Daerah',
                            'program' => [
                                [
                                    'nama' => 'Program Penunjang Urusan',
                                    'indikator' => 'Persentase pemenuhan layanan',
                                    'target_indikator' => '100',
                                    'anggaran_rp' => 300000,
                                    'kegiatan' => [
                                        [
                                            'nama' => 'Perencanaan dan Evaluasi Kinerja',
                                            'sub_kegiatan' => [
                                                [
                                                    'nama' => 'Penyusunan dokumen perencanaan',
                                                    'target_indikator' => '2 Dokumen',
                                                    'anggaran_rp' => 150000,
                                                    'rencana_aksi' => [
                                                        [
                                                            'ringkasan_aksi' => 'Menyusun dokumen Renja 2027',
                                                            'jadwal_bulan' => [true, true, false, false, false, false, false, false, false, false, false, false],
                                                            'tahapan' => [
                                                                ['nama' => 'Penyusunan Rancangan Awal', 'jadwal_bulan' => [true, false, false, false, false, false, false, false, false, false, false, false]],
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'pengesahan' => [
                'tempat' => 'Slawi',
                'tanggal' => '2026-01-09',
                'jabatan' => 'Kepala Bapperida Kab. Tegal',
                'nama' => 'MUHAMMAD FARIED WAJDY, S.Sos., M.Si.',
                'nip' => '19730801 199803 1003',
            ],
        ]);

        $this->artisan('import:rencana-aksi', ['--json' => $sampleJson, '--tahun' => 2026])
            ->expectsOutputToContain('Import Rencana Aksi berhasil diselesaikan!')
            ->assertExitCode(0);

        $tujuan = RencanaAksi::where('jenis', 'Tujuan')->firstOrFail();
        $this->assertEquals(22.58, (float) $tujuan->target_tw1);
        $this->assertEquals(300000.0, (float) $tujuan->anggaran_rp);

        $sasaran = $tujuan->children->firstOrFail();
        $this->assertEquals('Sasaran', $sasaran->jenis);

        $program = $sasaran->children->firstOrFail();
        $this->assertEquals('Program', $program->jenis);
        $this->assertEquals('Persentase pemenuhan layanan', $program->indikator);

        $subKegiatan = RencanaAksi::where('nama', 'Penyusunan dokumen perencanaan')->firstOrFail();
        $this->assertEquals('Sub Kegiatan', $subKegiatan->jenis);
        $this->assertEquals('2 Dokumen', $subKegiatan->target_indikator);

        // Bagian rencana_aksi/tahapan skema lama tidak menjadi node; jadwalnya digabung ke Sub Kegiatan
        $this->assertDatabaseMissing('rencana_aksi', ['nama' => 'Menyusun dokumen Renja 2027']);
        $this->assertDatabaseMissing('rencana_aksi', ['nama' => 'Penyusunan Rancangan Awal']);
        $this->assertEquals(
            [true, true, false, false, false, false, false, false, false, false, false, false],
            $subKegiatan->jadwalBulanNormalized()
        );

        $pengesahan = RencanaAksiPengesahan::where('tahun', 2026)->firstOrFail();
        $this->assertEquals('Slawi', $pengesahan->tempat);
    }

    public function test_import_xlsx_parser_klasifikasi_hierarki_jadwal_dan_pengesahan(): void
    {
        $path = $this->buatFixtureXlsx();

        try {
            $stats = app(RencanaAksiImport::class)->fromXlsx($path);
        } finally {
            @unlink($path);
        }

        $this->assertEquals(9, $stats['created']);
        $this->assertEquals(1, $stats['merged']);
        $this->assertTrue($stats['pengesahan']);

        // Tahun di-infer dari judul "RENCANA AKSI TAHUN 2027"
        $this->assertEquals(1, RencanaAksi::where('tahun', 2027)->where('jenis', 'Tujuan')->count());
        $this->assertEquals(1, RencanaAksi::where('tahun', 2027)->where('jenis', 'Sasaran')->count());
        $this->assertEquals(2, RencanaAksi::where('tahun', 2027)->where('jenis', 'Program')->count());
        $this->assertEquals(2, RencanaAksi::where('tahun', 2027)->where('jenis', 'Kegiatan')->count());
        $this->assertEquals(3, RencanaAksi::where('tahun', 2027)->where('jenis', 'Sub Kegiatan')->count());
        $this->assertEquals(0, RencanaAksi::where('tahun', 2027)->where('jenis', 'Rencana Aksi')->count());
        $this->assertEquals(0, RencanaAksi::where('tahun', 2027)->where('jenis', 'Tahapan')->count());

        // Rollup anggaran: Tujuan = Sasaran = ProgramAlpha + ProgramReferenced
        $tujuan = RencanaAksi::where('tahun', 2027)->where('jenis', 'Tujuan')->firstOrFail();
        $this->assertEquals(225000.0, (float) $tujuan->anggaran_rp);
        $this->assertEquals(100.0, (float) $tujuan->target_tw4);

        // Program kedua terdeteksi lewat referensi formula A-row (bukan first-G)
        $programReferenced = RencanaAksi::where('tahun', 2027)->where('nama', 'Program Referenced')->firstOrFail();
        $this->assertEquals('Program', $programReferenced->jenis);
        $this->assertEquals(25000.0, (float) $programReferenced->anggaran_rp);

        // Jadwal dari arsiran baris rencana aksi/tahapan tergabung ke Sub Kegiatan Gamma
        // (bulan 1-2 dari RA utama, bulan 4 dari tahapan; bulan 5 putih solid tetap false)
        $gamma = RencanaAksi::where('tahun', 2027)->where('nama', 'Sub Kegiatan Gamma')->firstOrFail();
        $jadwal = $gamma->jadwalBulanNormalized();
        $this->assertTrue($jadwal[0]);
        $this->assertTrue($jadwal[1]);
        $this->assertTrue($jadwal[3]);
        $this->assertFalse($jadwal[4]);
        $this->assertFalse($jadwal[11]);

        // Jadwal RA kedua (bulan 12) tergabung ke Sub Kegiatan Delta
        $delta = RencanaAksi::where('tahun', 2027)->where('nama', 'Sub Kegiatan Delta')->firstOrFail();
        $this->assertTrue($delta->jadwalBulanNormalized()[11]);

        // Baris lanjutan H/I digabung ke Sub Kegiatan di atasnya (bukan node baru)
        $zeta = RencanaAksi::where('tahun', 2027)->where('nama', 'Sub Kegiatan Zeta')->firstOrFail();
        $this->assertStringContainsString('Indikator tambahan', (string) $zeta->indikator);

        // Pengesahan: tanggal Indonesia diparse
        $pengesahan = RencanaAksiPengesahan::where('tahun', 2027)->firstOrFail();
        $this->assertEquals('Sigawi', $pengesahan->tempat);
        $this->assertEquals('2027-02-02', $pengesahan->tanggal->toDateString());
        $this->assertEquals('Kepala Badan Uji', $pengesahan->jabatan);
        $this->assertEquals('123456 789012 345678', $pengesahan->nip);
    }

    /**
     * Buat file xlsx uji meniru struktur dokumen Rencana Aksi Bapperida:
     * judul, header, baris data (formula rollup, arsiran jadwal, baris lanjutan),
     * dan blok tanda tangan.
     */
    protected function buatFixtureXlsx(): string
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('RENCANA AKSI 2027');

        $sheet->getCell('A1')->setValue('RENCANA AKSI TAHUN 2027');
        $sheet->getCell('A2')->setValue('BADAN UJI PERENCANAAN (BUPERTA)');
        $sheet->getCell('A4')->setValue('Sasaran Strategis');
        $sheet->getCell('K4')->setValue('Rencana Aksi');
        $sheet->getCell('L4')->setValue('Jadwal Kegiatan / Output / Outcome');
        $sheet->getCell('X4')->setValue('Penanggung jawab');

        // Tujuan (R7) & Sasaran (R8) — kolom A, formula J merujuk baris anak
        $sheet->getCell('A7')->setValue('Tujuan Satu');
        $sheet->getCell('B7')->setValue('IKU Tujuan');
        $sheet->getCell('C7')->setValue(25);
        $sheet->getCell('D7')->setValue(50);
        $sheet->getCell('E7')->setValue(75);
        $sheet->getCell('F7')->setValue(100);
        $sheet->getCell('I7')->setValue(100);
        $sheet->getCell('J7')->setValue('=J8');
        $sheet->getCell('X7')->setValue('Kepala Badan');

        $sheet->getCell('A8')->setValue('Sasaran Satu');
        $sheet->getCell('B8')->setValue('IKU Sasaran');
        $sheet->getCell('F8')->setValue(100);
        $sheet->getCell('J8')->setValue('=J9+J17');
        $sheet->getCell('X8')->setValue('Kepala Badan');

        // Program pertama (R9): baris G pertama setelah baris A
        $sheet->getCell('G9')->setValue('Program Alpha');
        $sheet->getCell('H9')->setValue('Indikator Program Alpha');
        $sheet->getCell('I9')->setValue('100');
        $sheet->getCell('J9')->setValue('=J10');
        $sheet->getCell('X9')->setValue('Sekretaris');

        // Kegiatan (R10): J formula SUM
        $sheet->getCell('G10')->setValue('Kegiatan Beta');
        $sheet->getCell('H10')->setValue('Indikator Kegiatan');
        $sheet->getCell('J10')->setValue('=SUM(J11:J14)');

        // Sub Kegiatan (R11): J numerik
        $sheet->getCell('G11')->setValue('Sub Kegiatan Gamma');
        $sheet->getCell('H11')->setValue('Indikator Sub Gamma');
        $sheet->getCell('I11')->setValue('2 Dokumen');
        $sheet->getCell('J11')->setValue(150000);

        // Rencana Aksi (R12) + Tahapan (R13): kolom K + arsiran L-W
        $sheet->getCell('K12')->setValue('Rencana Aksi utama');
        $sheet->getCell('K13')->setValue('Tahapan satu');

        // Sub Kegiatan kedua (R14)
        $sheet->getCell('G14')->setValue('Sub Kegiatan Delta');
        $sheet->getCell('J14')->setValue(50000);

        // Rencana Aksi kedua (R15)
        $sheet->getCell('K15')->setValue('Rencana Aksi dua');

        // Program kedua (R17): terdeteksi via referensi formula baris A (R8)
        $sheet->getCell('G17')->setValue('Program Referenced');
        $sheet->getCell('J17')->setValue('=J18');

        $sheet->getCell('G18')->setValue('Kegiatan Epsilon');
        $sheet->getCell('J18')->setValue('=SUM(J19:J19)');

        $sheet->getCell('G19')->setValue('Sub Kegiatan Zeta');
        $sheet->getCell('H19')->setValue('Indikator Zeta');
        $sheet->getCell('J19')->setValue(25000);

        // Baris lanjutan (R20): H/I milik Sub Kegiatan Zeta — harus digabung
        $sheet->getCell('H20')->setValue('Indikator tambahan');
        $sheet->getCell('I20')->setValue('50');

        // Blok tanda tangan (kolom Q)
        $sheet->getCell('Q23')->setValue('Sigawi, 2 Februari 2027');
        $sheet->getCell('Q24')->setValue('Kepala Badan Uji');
        $sheet->getCell('Q26')->setValue('TESTER NAMA');
        $sheet->getCell('Q27')->setValue('NIP. 123456 789012 345678');

        // Arsiran jadwal: R12 bulan 1-2 (L,M) + satu sel putih solid (P, bulan 5)
        // R13 bulan 4 (O); R15 bulan 12 (W)
        $arsir = function (string $col, int $row, string $rgb) use ($sheet): void {
            $sheet->getCell($col.$row)->getStyle()->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB($rgb);
        };
        $arsir('L', 12, 'F8CBAD');
        $arsir('M', 12, '8496B0');
        $arsir('P', 12, 'FFFFFF');
        $arsir('O', 13, 'F8CBAD');
        $arsir('W', 15, 'F8CBAD');

        $path = tempnam(sys_get_temp_dir(), 'ra_test').'.xlsx';
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

        return $path;
    }
}
