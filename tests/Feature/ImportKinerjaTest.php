<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\PohonKinerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportKinerjaTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_import_kinerja_from_json_string(): void
    {
        Bidang::create(['nama' => 'Bidang PPEPD', 'kode' => 'PPEPD']);

        $sampleJson = json_encode([
            [
                'kode' => '5.01',
                'jenis_sasaran' => 'Sasaran',
                'deskripsi' => 'Meningkatkan Kualitas Tata Kelola Pemerintahan',
                'tahun' => 2026,
                'bidang' => ['PPEPD'],
                'children' => [
                    [
                        'kode' => '5.01.01',
                        'jenis_sasaran' => 'Program',
                        'deskripsi' => 'Program Penataan Birokrasi',
                        'bidang' => ['PPEPD'],
                    ],
                ],
            ],
        ]);

        $this->artisan('import:kinerja', ['--json' => $sampleJson])
            ->expectsOutputToContain('Import data kinerja berhasil diselesaikan!')
            ->assertExitCode(0);

        $sasaran = PohonKinerja::where('kode_unik', '5.01')->firstOrFail();
        $this->assertEquals('Meningkatkan Kualitas Tata Kelola Pemerintahan', $sasaran->deskripsi);

        $program = PohonKinerja::where('kode_unik', '5.01.01')->firstOrFail();
        $this->assertEquals($sasaran->id, $program->parent_id);

        $this->assertTrue($program->bidangs->contains(
            Bidang::where('kode', 'PPEPD')->firstOrFail()->id
        ));
    }
}
