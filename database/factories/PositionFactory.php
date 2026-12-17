<?php

namespace Database\Factories;

use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Position>
 */
class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        return [
            'nama_jabatan' => fake()->unique()->jobTitle(),
            'gaji_pokok' => fake()->numberBetween(5000000, 20000000),
        ];
    }
}
