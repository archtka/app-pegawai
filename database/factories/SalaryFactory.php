<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salary>
 */
class SalaryFactory extends Factory
{
    protected $model = Salary::class;

    public function definition(): array
    {
        $gajiPokok = fake()->numberBetween(5000000, 15000000);
        $tunjangan = fake()->numberBetween(500000, 3000000);
        $potongan = fake()->numberBetween(0, 500000);

        return [
            'karyawan_id' => Employee::factory(),
            'bulan' => now()->format('Y-m'),
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => ($gajiPokok + $tunjangan) - $potongan,
        ];
    }
}
