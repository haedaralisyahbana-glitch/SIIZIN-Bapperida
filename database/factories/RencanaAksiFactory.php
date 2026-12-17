<?php

namespace Database\Factories;

use App\Models\RencanaAksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RencanaAksi>
 */
class RencanaAksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parent_id' => null,
            'tahun' => 2026,
            'jenis' => RencanaAksi::JENIS_TUJUAN,
            'nama' => 'Meningkatkan Kualitas Perencanaan dan Riset Inovasi',
            'indikator_kinerja_utama' => 'Indeks Perencanaan dan Riset Inovasi',
            'indikator' => null,
            'target_indikator' => null,
            'target_tw1' => 22.58,
            'target_tw2' => 45.15,
            'target_tw3' => 67.73,
            'target_tw4' => 90.30,
            'anggaran_rp' => 7108968272,
            'penanggung_jawab' => 'Kepala Badan',
            'jadwal_bulan' => null,
        ];
    }

    /**
     * Node Sub Kegiatan dengan jadwal 12 bulan.
     */
    public function jadwal(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'indikator_kinerja_utama' => null,
            'target_tw1' => null,
            'target_tw2' => null,
            'target_tw3' => null,
            'target_tw4' => null,
            'anggaran_rp' => 0,
            'penanggung_jawab' => null,
            'jadwal_bulan' => [
                true, true, true, false, false, false,
                false, false, false, false, false, false,
            ],
        ]);
    }
}
