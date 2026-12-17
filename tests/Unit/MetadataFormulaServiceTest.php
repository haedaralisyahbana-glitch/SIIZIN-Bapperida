<?php

namespace Tests\Unit;

use App\Models\IndikatorRenstra;
use App\Services\MetadataFormulaService;
use Tests\TestCase;

class MetadataFormulaServiceTest extends TestCase
{
    public function test_rumus_index_komposit_menggunakan_operata_desimal_koma(): void
    {
        $metadata = new IndikatorRenstra([
            'kode_indikator' => 'RENSTRA-2025-01',
            'formula_key' => 'weighted_index',
        ]);

        $result = app(MetadataFormulaService::class)->evaluate($metadata, [
            'indeks_perencanaan' => '99',
            'indeks_riset_inovasi' => '82,35',
        ]);

        $this->assertSame(92.34, $result['result']);
        $this->assertNull($result['error']);
    }

    public function test_rumus_komposit_menggunakan_hasil_metadata_terhubung(): void
    {
        $metadata = new IndikatorRenstra([
            'kode_indikator' => 'RENSTRA-2025-01',
            'formula_key' => 'weighted_index',
        ]);

        $result = app(MetadataFormulaService::class)->evaluate($metadata, [], [
            'RENSTRA-2025-02' => 99,
            'RENSTRA-2025-03' => 82.35,
        ]);

        $this->assertSame(92.34, $result['result']);
    }

    public function test_rumus_rata_rata_i_menghitung_hanya_komponen_yang_terisi(): void
    {
        $metadata = new IndikatorRenstra([
            'kode_indikator' => 'RENSTRA-2025-02',
            'formula_key' => 'average_i',
        ]);

        $result = app(MetadataFormulaService::class)->evaluate($metadata, [
            'i1' => '100',
            'i2' => '80',
        ]);

        $this->assertSame(90.0, $result['result']);
    }

    public function test_rumus_raso_menghasilkan_persentase(): void
    {
        $metadata = new IndikatorRenstra([
            'kode_indikator' => 'RENSTRA-2025-09',
            'formula_key' => 'ratio_percent',
        ]);

        $result = app(MetadataFormulaService::class)->evaluate($metadata, [
            'numerator' => '3,9',
            'denominator' => '5',
        ]);

        $this->assertSame(78.0, $result['result']);
    }

    public function test_denominator_nol_menghasilkan_error(): void
    {
        $metadata = new IndikatorRenstra([
            'kode_indikator' => 'RENSTRA-2025-09',
            'formula_key' => 'ratio_percent',
        ]);

        $result = app(MetadataFormulaService::class)->evaluate($metadata, [
            'numerator' => '3,9',
            'denominator' => '0',
        ]);

        $this->assertNull($result['result']);
        $this->assertSame('Denominator harus lebih besar dari nol.', $result['error']);
    }

    public function test_target_terpakai_dihitung_dari_hasil_formula(): void
    {
        $this->assertSame(102.37, app(MetadataFormulaService::class)->achievementAgainstTarget(92.34, 90.20));
        $this->assertNull(app(MetadataFormulaService::class)->achievementAgainstTarget(92.34, 0));
    }
}
