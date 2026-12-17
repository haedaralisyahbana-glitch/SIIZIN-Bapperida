<?php

namespace App\Services;

use App\Models\Tahun;
use Illuminate\Support\Collection;

class TahunAktifService
{
    public const SESSION_KEY = 'tahun_aktif';

    /**
     * Dapatkan tahun aktif dari session atau default database/konfigurasi.
     */
    public function getTahunAktif(): int
    {
        $sessionTahun = session(self::SESSION_KEY);
        if ($sessionTahun && Tahun::isValid((int) $sessionTahun)) {
            return (int) $sessionTahun;
        }

        $default = Tahun::tahunDefault();
        $tahun = $default ?: (int) config('moci.tahun_aktif', 2026);
        session([self::SESSION_KEY => $tahun]);

        return $tahun;
    }

    /**
     * Ubah tahun aktif di session pengguna jika valid.
     */
    public function setTahunAktif(int $tahun): bool
    {
        if (! Tahun::isValid($tahun)) {
            return false;
        }

        session([self::SESSION_KEY => $tahun]);

        return true;
    }

    /**
     * Ambil daftar seluruh tahun yang aktif untuk dropdown.
     */
    public function getDaftarTahun(): Collection
    {
        return Tahun::daftarTahun();
    }

    /**
     * Dapatkan model Tahun untuk tahun yang sedang aktif.
     */
    public function getTahunAktifModel(): ?Tahun
    {
        $tahun = $this->getTahunAktif();

        return Tahun::where('tahun', $tahun)->first();
    }
}
