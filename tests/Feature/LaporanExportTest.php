<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class LaporanExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
        $this->seed(DemoDataSeeder::class);
    }

    public function test_ekspor_docx_menggunakan_template_variable(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-docx', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $content = $response->streamedContent();
        $this->assertNotEmpty($content, 'Isi dokumen DOCX tidak boleh kosong.');

        // Header ZIP dari file .docx (PK\x03\x04)
        $this->assertSame('PK', substr($content, 0, 2), 'File yang dihasilkan bukan arsip DOCX valid.');
    }

    public function test_operator_tidak_bisa_ekspor_docx(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $response = $this->actingAs($operator)
            ->get(route('laporan.ekspor-docx', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertForbidden();
    }

    public function test_ekspor_pdf_berhasil_oleh_admin(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-pdf', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_ekspor_xlsx_berhasil_oleh_admin(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-xlsx', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $content = $response->streamedContent();
        $this->assertNotEmpty($content, 'Isi dokumen XLSX tidak boleh kosong.');
        $this->assertSame('PK', substr($content, 0, 2), 'File yang dihasilkan bukan arsip XLSX valid.');
    }

    public function test_ekspor_xlsx_menggunakan_template_rencana_aksi(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        RencanaAksiPengesahan::updateOrCreate(
            ['tahun' => 2026],
            ['nama' => 'PEJABAT UJI EKSPOR XLSX', 'nip' => '12345678 123456 1']
        );
        RencanaAksi::factory()->create([
            'tahun' => 2026,
            'nama' => 'TUJUAN UJI EKSPOR XLSX 2026',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-xlsx', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringContainsString(
            'Laporan Rencana Aksi 2026',
            (string) $response->headers->get('content-disposition'),
            'Nama file download harus memuat judul laporan dan tahun.'
        );

        $tempFile = tempnam(sys_get_temp_dir(), 'moci-xlsx');
        file_put_contents($tempFile, $response->streamedContent());

        $sheet = IOFactory::load($tempFile)->getActiveSheet();
        unlink($tempFile);

        $this->assertSame('RENCANA AKSI TAHUN 2026', $sheet->getCell('A1')->getValue());

        $foundNode = false;
        $foundSignature = false;
        for ($row = 7; $row <= 400; $row++) {
            if ($sheet->getCell('A'.$row)->getValue() === 'TUJUAN UJI EKSPOR XLSX 2026') {
                $foundNode = true;
            }
            if ($sheet->getCell('Q'.$row)->getValue() === 'PEJABAT UJI EKSPOR XLSX') {
                $foundSignature = true;
            }
        }

        $this->assertTrue($foundNode, 'Node Rencana Aksi uji tidak ditemukan di kolom A output xlsx.');
        $this->assertTrue($foundSignature, 'Nama pejabat pengesahan tidak ditemukan di blok tanda tangan output xlsx.');
    }

    public function test_ekspor_xlsx_filter_bidang_membatasi_pohon(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();
        $bidang = Bidang::where('kode', 'RENDALEV')->firstOrFail();

        RencanaAksi::factory()->create([
            'tahun' => 2026,
            'nama' => 'TUJUAN RENDALEV UJI',
            'penanggung_jawab' => 'Kabid Rendalev',
        ]);
        RencanaAksi::factory()->create([
            'tahun' => 2026,
            'nama' => 'TUJUAN PPM UJI',
            'penanggung_jawab' => 'Kabid PPM',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-xlsx', ['tahun' => 2026, 'triwulan' => 2, 'bidang' => $bidang->id]));

        $response->assertOk();

        $tempFile = tempnam(sys_get_temp_dir(), 'moci-xlsx');
        file_put_contents($tempFile, $response->streamedContent());

        $sheet = IOFactory::load($tempFile)->getActiveSheet();
        unlink($tempFile);

        $foundRendalev = false;
        $foundPpm = false;
        for ($row = 7; $row <= 100; $row++) {
            $value = $sheet->getCell('A'.$row)->getValue();
            if ($value === 'TUJUAN RENDALEV UJI') {
                $foundRendalev = true;
            }
            if ($value === 'TUJUAN PPM UJI') {
                $foundPpm = true;
            }
        }

        $this->assertTrue($foundRendalev, 'Subtree bidang Rendalev hilang saat filter bidang aktif.');
        $this->assertFalse($foundPpm, 'Subtree bidang lain ikut tampil padahal difilter.');
    }

    public function test_ekspor_csv_berhasil_oleh_admin(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('laporan.ekspor-csv', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Tersimpan', $response->streamedContent());
    }

    public function test_operator_tidak_bisa_ekspor_xlsx(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $response = $this->actingAs($operator)
            ->get(route('laporan.ekspor-xlsx', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertForbidden();
    }
}
