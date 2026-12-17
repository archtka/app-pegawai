<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itDept = Department::firstOrCreate(['nama_departemen' => 'Teknologi Informasi']);
        $hrDept = Department::firstOrCreate(['nama_departemen' => 'Sumber Daya Manusia']);
        $finDept = Department::firstOrCreate(['nama_departemen' => 'Keuangan & Akuntansi']);
        $opsDept = Department::firstOrCreate(['nama_departemen' => 'Operasional']);

        $engineerPos = Position::firstOrCreate(
            ['nama_jabatan' => 'Software Engineer'],
            ['gaji_pokok' => 9500000]
        );
        $managerPos = Position::firstOrCreate(
            ['nama_jabatan' => 'IT Manager'],
            ['gaji_pokok' => 16000000]
        );
        $hrPos = Position::firstOrCreate(
            ['nama_jabatan' => 'HR Specialist'],
            ['gaji_pokok' => 7500000]
        );
        $financePos = Position::firstOrCreate(
            ['nama_jabatan' => 'Finance Analyst'],
            ['gaji_pokok' => 8500000]
        );
        $opsPos = Position::firstOrCreate(
            ['nama_jabatan' => 'Operations Supervisor'],
            ['gaji_pokok' => 8000000]
        );

        $employees = [
            [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi.santoso@apppegawai.test',
                'nomor_telepon' => '081234567890',
                'tanggal_lahir' => '1995-05-10',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta Pusat',
                'tanggal_masuk' => '2023-01-15',
                'departemen_id' => $itDept->id,
                'jabatan_id' => $engineerPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@apppegawai.test',
                'nomor_telepon' => '081298765432',
                'tanggal_lahir' => '1992-08-22',
                'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'tanggal_masuk' => '2022-03-01',
                'departemen_id' => $hrDept->id,
                'jabatan_id' => $hrPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Andi Wijaya',
                'email' => 'andi.wijaya@apppegawai.test',
                'nomor_telepon' => '081355667788',
                'tanggal_lahir' => '1989-11-04',
                'alamat' => 'Jl. Gatot Subroto No. 12, Bandung',
                'tanggal_masuk' => '2021-06-10',
                'departemen_id' => $itDept->id,
                'jabatan_id' => $managerPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Dewi Lestari',
                'email' => 'dewi.lestari@apppegawai.test',
                'nomor_telepon' => '081511223344',
                'tanggal_lahir' => '1994-02-18',
                'alamat' => 'Jl. Diponegoro No. 88, Surabaya',
                'tanggal_masuk' => '2023-04-20',
                'departemen_id' => $finDept->id,
                'jabatan_id' => $financePos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Rizky Pratama',
                'email' => 'rizky.pratama@apppegawai.test',
                'nomor_telepon' => '081722334455',
                'tanggal_lahir' => '1996-09-30',
                'alamat' => 'Jl. Ahmad Yani No. 27, Semarang',
                'tanggal_masuk' => '2024-02-01',
                'departemen_id' => $opsDept->id,
                'jabatan_id' => $opsPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Nadia Putri',
                'email' => 'nadia.putri@apppegawai.test',
                'nomor_telepon' => '081833445566',
                'tanggal_lahir' => '1997-12-12',
                'alamat' => 'Jl. Malioboro No. 5, Yogyakarta',
                'tanggal_masuk' => '2024-05-12',
                'departemen_id' => $itDept->id,
                'jabatan_id' => $engineerPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@apppegawai.test',
                'nomor_telepon' => '081944556677',
                'tanggal_lahir' => '1993-07-07',
                'alamat' => 'Jl. Pemuda No. 19, Surabaya',
                'tanggal_masuk' => '2022-09-01',
                'departemen_id' => $finDept->id,
                'jabatan_id' => $financePos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Rina Kartika',
                'email' => 'rina.kartika@apppegawai.test',
                'nomor_telepon' => '082155667788',
                'tanggal_lahir' => '1991-04-15',
                'alamat' => 'Jl. Asia Afrika No. 33, Bandung',
                'tanggal_masuk' => '2022-11-10',
                'departemen_id' => $hrDept->id,
                'jabatan_id' => $hrPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Hendra Gunawan',
                'email' => 'hendra.gunawan@apppegawai.test',
                'nomor_telepon' => '082266778899',
                'tanggal_lahir' => '1990-01-25',
                'alamat' => 'Jl. Raya Darmo No. 70, Surabaya',
                'tanggal_masuk' => '2021-08-17',
                'departemen_id' => $opsDept->id,
                'jabatan_id' => $opsPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Ayu Wulandari',
                'email' => 'ayu.wulandari@apppegawai.test',
                'nomor_telepon' => '085277889900',
                'tanggal_lahir' => '1998-03-09',
                'alamat' => 'Jl. Veteran No. 14, Malang',
                'tanggal_masuk' => '2024-07-01',
                'departemen_id' => $itDept->id,
                'jabatan_id' => $engineerPos->id,
                'status' => 'aktif',
            ],
            [
                'nama_lengkap' => 'Dimas Saputra',
                'email' => 'dimas.saputra@apppegawai.test',
                'nomor_telepon' => '085388990011',
                'tanggal_lahir' => '1995-10-19',
                'alamat' => 'Jl. Pahlawan No. 9, Semarang',
                'tanggal_masuk' => '2023-08-05',
                'departemen_id' => $opsDept->id,
                'jabatan_id' => $opsPos->id,
                'status' => 'nonaktif',
            ],
            [
                'nama_lengkap' => 'Laila Rahmawati',
                'email' => 'laila.rahmawati@apppegawai.test',
                'nomor_telepon' => '085699001122',
                'tanggal_lahir' => '1996-06-28',
                'alamat' => 'Jl. Kemang Raya No. 21, Jakarta Selatan',
                'tanggal_masuk' => '2024-01-08',
                'departemen_id' => $finDept->id,
                'jabatan_id' => $financePos->id,
                'status' => 'aktif',
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::updateOrCreate(
                ['email' => $employeeData['email']],
                $employeeData
            );
        }
    }
}
