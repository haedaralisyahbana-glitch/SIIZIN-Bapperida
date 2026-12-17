<?php

namespace Database\Factories;

use App\Models\IndikatorRenstra;
use Illuminate\Database\Eloquent\Factories\Factory;

class IndikatorRenstraTahunFactory extends Factory
{
    public function definition(): array
    {
        return [
            'indikator_renstra_id' => IndikatorRenstra::factory(),
            'tahun' => fake()->numberBetween(2025, 2029),
            'target' => fake()->randomFloat(2, 0, 100),
        ];
    }
}
