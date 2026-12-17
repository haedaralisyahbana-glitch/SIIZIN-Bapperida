<?php

namespace Database\Factories;

use App\Models\IndikatorRenstra;
use Illuminate\Database\Eloquent\Factories\Factory;

class IndikatorRenstraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_indikator' => 'RENSTRA-'.fake()->unique()->numerify('####'),
            'urutan' => fake()->numberBetween(1, 100),
            'tahun_mulai' => 2025,
            'tahun_akhir' => 2029,
            'tingkat' => fake()->randomElement([
                IndikatorRenstra::TINGKAT_TUJUAN,
                IndikatorRenstra::TINGKAT_SASARAN,
                IndikatorRenstra::TINGKAT_PROGRAM,
            ]),
            'nama_rencana' => fake()->sentence(4),
            'indikator' => fake()->sentence(5),
            'definisi_operasional' => fake()->paragraph(),
            'satuan' => fake()->randomElement(['Persentase (%)', 'Poin Indeks (0-100)']),
            'formula_perhitungan' => fake()->sentence(6),
            'interpretasi_indeks' => fake()->paragraph(),
            'sumber_data' => fake()->sentence(6),
            'penanggung_jawab_data' => fake()->company(),
            'frekuensi_pengukuran' => 'Tahunan',
            'arah_indikator' => IndikatorRenstra::ARAH_POSITIF,
            'target_2025' => fake()->randomFloat(2, 0, 100),
            'realisasi_2025' => fake()->randomFloat(2, 0, 100),
            'keterangan_target_2025' => null,
            'keterangan_realisasi_2025' => null,
        ];
    }
}
