<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'nama_lengkap' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'nomor_telepon' => fake()->numerify('08##########'),
            'tanggal_lahir' => fake()->dateTimeBetween('-45 years', '-21 years')->format('Y-m-d'),
            'alamat' => fake()->address(),
            'tanggal_masuk' => fake()->dateTimeBetween('-4 years', 'now')->format('Y-m-d'),
            'departemen_id' => Department::factory(),
            'jabatan_id' => Position::factory(),
            'status' => 'aktif',
        ];
    }
}
