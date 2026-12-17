<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin demo (password: password)
        User::updateOrCreate(
            ['email' => 'admin@apppegawai.test'],
            [
                'name' => 'Admin HR',
                'password' => Hash::make('password'),
            ]
        );

        // Seed Departemen, Jabatan, dan 12 Pegawai realistis
        $this->call(EmployeeSeeder::class);

        $employees = Employee::with('position')->where('status', 'aktif')->get();

        // Seed data absensi 3 hari terakhir (tanpa duplikat per karyawan & tanggal)
        $dates = [
            now()->subDays(2)->format('Y-m-d'),
            now()->subDay()->format('Y-m-d'),
            now()->format('Y-m-d'),
        ];

        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit'];

        foreach ($employees->take(8) as $index => $employee) {
            foreach ($dates as $dayOffset => $date) {
                $status = $statuses[($index + $dayOffset) % count($statuses)];

                $existing = Attendance::where('karyawan_id', $employee->id)
                    ->whereDate('tanggal', $date)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'waktu_masuk' => $status === 'hadir' ? '08:00' : null,
                        'waktu_keluar' => $status === 'hadir' ? '17:00' : null,
                        'status_absensi' => $status,
                    ]);
                } else {
                    Attendance::create([
                        'karyawan_id' => $employee->id,
                        'tanggal' => $date,
                        'waktu_masuk' => $status === 'hadir' ? '08:00' : null,
                        'waktu_keluar' => $status === 'hadir' ? '17:00' : null,
                        'status_absensi' => $status,
                    ]);
                }
            }
        }

        // Seed data penggajian bulan lalu & bulan ini (tanpa duplikat per karyawan & bulan)
        $months = [
            now()->subMonth()->format('Y-m'),
            now()->format('Y-m'),
        ];

        foreach ($employees as $index => $employee) {
            if (!$employee->position) {
                continue;
            }

            $gajiPokok = (float) $employee->position->gaji_pokok;
            $tunjangan = 1000000 + (($index % 4) * 500000);
            $potongan = ($index % 3) * 150000;
            $totalGaji = max(0, ($gajiPokok + $tunjangan) - $potongan);

            foreach ($months as $month) {
                Salary::updateOrCreate(
                    [
                        'karyawan_id' => $employee->id,
                        'bulan' => $month,
                    ],
                    [
                        'gaji_pokok' => $gajiPokok,
                        'tunjangan' => $tunjangan,
                        'potongan' => $potongan,
                        'total_gaji' => $totalGaji,
                    ]
                );
            }
        }
    }
}
