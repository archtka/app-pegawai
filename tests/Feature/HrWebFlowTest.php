<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrWebFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_view_hr_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@apppegawai.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@apppegawai.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get('/');
        $dashboard->assertOk();
        $dashboard->assertSee('Dashboard HR');
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@apppegawai.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@apppegawai.test',
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_admin_can_create_employee_and_duplicate_email_is_rejected(): void
    {
        $user = User::factory()->create();
        $department = Department::factory()->create();
        $position = Position::factory()->create(['gaji_pokok' => 8000000]);

        $payload = [
            'nama_lengkap' => 'Rani Kusuma',
            'email' => 'rani@apppegawai.test',
            'nomor_telepon' => '081234567890',
            'tanggal_lahir' => '1996-04-12',
            'alamat' => 'Jl. Melati No. 10',
            'tanggal_masuk' => '2025-01-10',
            'status' => 'aktif',
            'departemen_id' => $department->id,
            'jabatan_id' => $position->id,
        ];

        $this->actingAs($user)
            ->post('/employees', $payload)
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employees', ['email' => 'rani@apppegawai.test']);

        $this->actingAs($user)
            ->post('/employees', $payload)
            ->assertSessionHasErrors('email');
    }

    public function test_department_with_employees_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $department = Department::factory()->create(['nama_departemen' => 'Teknologi Informasi']);
        $position = Position::factory()->create();
        Employee::factory()->create([
            'departemen_id' => $department->id,
            'jabatan_id' => $position->id,
        ]);

        $this->actingAs($user)
            ->delete("/departments/{$department->id}")
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    public function test_attendance_edit_normalizes_mysql_time_format(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $attendance = Attendance::factory()->create([
            'karyawan_id' => $employee->id,
            'tanggal' => '2026-12-10',
            'waktu_masuk' => '08:00:00',
            'waktu_keluar' => '17:00:00',
            'status_absensi' => 'hadir',
        ]);

        $this->actingAs($user)
            ->put("/attendances/{$attendance->id}", [
                'karyawan_id' => $employee->id,
                'tanggal' => '2026-12-10',
                'waktu_masuk' => '08:15:00',
                'waktu_keluar' => '17:30:00',
                'status_absensi' => 'hadir',
            ])
            ->assertRedirect(route('attendances.index'))
            ->assertSessionHas('success');

        $attendance->refresh();
        $this->assertSame('08:15', $attendance->waktu_masuk);
        $this->assertSame('17:30', $attendance->waktu_keluar);
    }

    public function test_salary_calculates_total_on_server_and_blocks_negative_net_salary(): void
    {
        $user = User::factory()->create();
        $position = Position::factory()->create(['gaji_pokok' => 10000000]);
        $employee = Employee::factory()->create(['jabatan_id' => $position->id]);

        // Potongan lebih besar dari gaji pokok + tunjangan harus ditolak
        $this->actingAs($user)
            ->post('/salaries', [
                'karyawan_id' => $employee->id,
                'bulan' => '2026-12',
                'tunjangan' => 500000,
                'potongan' => 12000000,
            ])
            ->assertSessionHasErrors('potongan');

        $this->assertSame(0, Salary::count());

        // Data valid dihitung di server: 10.000.000 + 1.500.000 - 250.000 = 11.250.000
        $this->actingAs($user)
            ->post('/salaries', [
                'karyawan_id' => $employee->id,
                'bulan' => '2026-12',
                'tunjangan' => 1500000,
                'potongan' => 250000,
            ])
            ->assertRedirect(route('salaries.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('salaries', [
            'karyawan_id' => $employee->id,
            'bulan' => '2026-12',
            'total_gaji' => 11250000,
        ]);
    }
}
