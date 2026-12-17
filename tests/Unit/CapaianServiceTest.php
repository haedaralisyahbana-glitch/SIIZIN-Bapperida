<?php

namespace Tests\Unit;

use App\Services\CapaianService;
use Tests\TestCase;

class CapaianServiceTest extends TestCase
{
    public function test_formula_positive_searah(): void
    {
        $svc = app(CapaianService::class);

        $this->assertSame(90.0, $svc->capaianFisik(100, 90, 'positive'));
    }

    public function test_formula_unfavorable_negative(): void
    {
        $svc = app(CapaianService::class);

        $hasil = $svc->capaianFisik(6.20, 6.05, 'negative');
        $this->assertSame(102.42, $hasil);
    }

    public function test_klasifikasi_capaian_sesuai_design(): void
    {
        $svc = app(CapaianService::class);

        $this->assertSame('positive', $svc->klasifikasiCapaian(100));
        $this->assertSame('positive', $svc->klasifikasiCapaian(101.4));
        $this->assertSame('normal', $svc->klasifikasiCapaian(85));
        $this->assertSame('warning', $svc->klasifikasiCapaian(79));
        $this->assertSame('critical', $svc->klasifikasiCapaian(49));
    }

    public function test_efisiensi_anggaran(): void
    {
        $svc = app(CapaianService::class);

        $this->assertSame(1.25, $svc->efisiensiAnggaran(100, 80));
        $this->assertSame(0.0, $svc->efisiensiAnggaran(100, 0));
    }
}
