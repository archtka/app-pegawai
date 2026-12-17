<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class HrApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_blocks_unauthenticated_requests(): void
    {
        $this->getJson('/api/v1/employees')->assertUnauthorized();
    }

    public function test_api_login_me_and_logout_lifecycle(): void
    {
        User::factory()->create([
            'name' => 'Admin HR',
            'email' => 'admin@apppegawai.test',
            'password' => bcrypt('password'),
        ]);

        // Password salah ditolak 401
        $this->postJson('/api/v1/login', [
            'email' => 'admin@apppegawai.test',
            'password' => 'wrong',
        ])->assertUnauthorized();

        // Login benar dapat Bearer Token
        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => 'admin@apppegawai.test',
            'password' => 'password',
        ])->assertOk()->assertJsonStructure([
            'message',
            'token_type',
            'token',
            'user' => ['id', 'name', 'email'],
        ]);

        $token = $loginResponse->json('token');

        // Cek profil /me pakai token
        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@apppegawai.test');

        // Logout mencabut token dari database
        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk();

        $this->assertSame(0, PersonalAccessToken::count());
    }

    public function test_api_employee_search_create_and_validation_error(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $department = Department::factory()->create(['nama_departemen' => 'Engineering']);
        $position = Position::factory()->create(['nama_jabatan' => 'Backend Developer', 'gaji_pokok' => 11000000]);

        // Validasi gagal harus kembali 422 JSON (memakai ulang EmployeeRequest)
        $this->withToken($token)
            ->postJson('/api/v1/employees', [
                'nama_lengkap' => '',
                'email' => 'bukan-email',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_lengkap', 'email']);

        // Tambah pegawai valid -> 201 Created
        $this->withToken($token)
            ->postJson('/api/v1/employees', [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@apppegawai.test',
                'tanggal_masuk' => '2026-01-01',
                'status' => 'aktif',
                'departemen_id' => $department->id,
                'jabatan_id' => $position->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.nama_lengkap', 'Budi Santoso')
            ->assertJsonPath('data.department.nama_departemen', 'Engineering');

        // Filter search
        $this->withToken($token)
            ->getJson('/api/v1/employees?search=Budi&status=aktif')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_api_department_delete_returns_conflict_when_in_use(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $department = Department::factory()->create();
        $position = Position::factory()->create();
        Employee::factory()->create([
            'departemen_id' => $department->id,
            'jabatan_id' => $position->id,
        ]);

        $this->withToken($token)
            ->deleteJson("/api/v1/departments/{$department->id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    public function test_api_salary_creation_computes_total_on_server(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $position = Position::factory()->create(['gaji_pokok' => 9000000]);
        $employee = Employee::factory()->create(['jabatan_id' => $position->id]);

        $this->withToken($token)
            ->postJson('/api/v1/salaries', [
                'karyawan_id' => $employee->id,
                'bulan' => '2026-12',
                'tunjangan' => 1000000,
                'potongan' => 200000,
            ])
            ->assertCreated()
            ->assertJsonPath('data.gaji_pokok', 9000000)
            ->assertJsonPath('data.total_gaji', 9800000);
    }
}
