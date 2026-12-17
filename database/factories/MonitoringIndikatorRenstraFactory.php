<?php

namespace Database\Factories;

use App\Models\IndikatorRenstra;
use App\Models\RencanaAksi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MonitoringIndikatorRenstraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rencana_aksi_id' => RencanaAksi::factory(),
            'indikator_renstra_id' => IndikatorRenstra::factory(),
            'tahun' => 2026,
            'triwulan' => fake()->numberBetween(1, 4),
            'formula_key' => 'manual',
            'formula_snapshot' => 'Capaian manual',
            'target_nilai' => 100,
            'capaian_formula' => null,
            'capaian_terpakai' => 80,
            'operand_values' => [],
            'error_message' => null,
        ];
    }
}
