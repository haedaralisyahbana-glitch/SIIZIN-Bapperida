<?php

namespace App\Services;

/**
 * Service perhitungan capaian kinerja MOCI Bapperida.
 */
class CapaianService
{
    public const SIFAT_POSITIVE = 'positive';

    public const SIFAT_NEGATIVE = 'negative';

    /**
     * Hitung capaian fisik (%) untuk satu angka realisasi terhadap target.
     */
    public function capaianFisik(float $targetFisik, float $realisasiFisik, string $sifatIndikator): float
    {
        if ($targetFisik == 0) {
            return 0.0;
        }

        if ($sifatIndikator === self::SIFAT_NEGATIVE) {
            $capaian = ((2 * $targetFisik) - $realisasiFisik) / $targetFisik * 100;
        } else {
            $capaian = ($realisasiFisik / $targetFisik) * 100;
        }

        return round($capaian, 2);
    }

    /**
     * Efisiensi anggaran: rasio % capaian fisik terhadap % serapan anggaran.
     */
    public function efisiensiAnggaran(float $persentaseFisik, float $persentaseSerapan): float
    {
        if ($persentaseSerapan <= 0) {
            return 0.0;
        }

        return round($persentaseFisik / $persentaseSerapan, 2);
    }

    /**
     * Klasifikasi status capaian berdasar DESIGN.md.
     *  >= 100  -> Evergreen (positive)
     *  50-79   -> Muted Amber (warning)
     *  < 50    -> Crimson Danger (critical)
     *  80-99   -> aman (default)
     */
    public function klasifikasiCapaian(float $capaian): string
    {
        if ($capaian >= 100) {
            return 'positive';
        }
        if ($capaian < 50) {
            return 'critical';
        }
        if ($capaian < 80) {
            return 'warning';
        }

        return 'normal';
    }
}
