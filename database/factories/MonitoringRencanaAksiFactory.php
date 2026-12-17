<?php

namespace Database\Factories;

use App\Models\MonitoringRencanaAksi;
use App\Models\RencanaAksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MonitoringRencanaAksi>
 */
class MonitoringRencanaAksiFactory extends Factory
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
            'triwulan' => 1,
            'capaian_kinerja' => 85.00,
            'catatan_evaluasi' => 'Penyusunan berjalan tepat waktu.',
            'rekomendasi' => 'Pertahankan koordinasi antarbidang.',
            'status' => MonitoringRencanaAksi::STATUS_DRAFT,
        ];
    }
}
