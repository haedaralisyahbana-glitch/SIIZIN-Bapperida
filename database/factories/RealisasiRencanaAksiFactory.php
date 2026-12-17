<?php

namespace Database\Factories;

use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RealisasiRencanaAksi>
 */
class RealisasiRencanaAksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rencana_aksi_id' => RencanaAksi::factory(),
            'tahun' => 2026,
            'realisasi_bulan' => [
                true, true, true, false, false, false,
                false, false, false, false, false, false,
            ],
        ];
    }
}
