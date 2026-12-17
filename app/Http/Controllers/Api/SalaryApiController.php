<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SalaryRequest;
use App\Http\Resources\SalaryResource;
use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SalaryApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 100);

        $query = Salary::with(['employee.position'])
            ->latest('bulan')
            ->latest('id');

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->string('bulan')->value());
        }

        if ($request->filled('karyawan_id')) {
            $query->where('karyawan_id', $request->integer('karyawan_id'));
        }

        return SalaryResource::collection($query->paginate($perPage));
    }

    public function store(SalaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $employee = Employee::with('position')->findOrFail($data['karyawan_id']);

        $gajiPokok = (float) $employee->position->gaji_pokok;
        $tunjangan = (float) $data['tunjangan'];
        $potongan = (float) $data['potongan'];
        $totalGaji = ($gajiPokok + $tunjangan) - $potongan;

        $salary = Salary::create([
            'karyawan_id' => $data['karyawan_id'],
            'bulan' => $data['bulan'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
        ]);

        $salary->load('employee.position');

        return (new SalaryResource($salary))
            ->additional(['message' => 'Data penggajian berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Salary $salary): SalaryResource
    {
        $salary->load('employee.position');

        return new SalaryResource($salary);
    }

    public function update(SalaryRequest $request, Salary $salary): SalaryResource
    {
        $data = $request->validated();
        $employee = Employee::with('position')->findOrFail($data['karyawan_id']);

        $gajiPokok = (float) $employee->position->gaji_pokok;
        $tunjangan = (float) $data['tunjangan'];
        $potongan = (float) $data['potongan'];
        $totalGaji = ($gajiPokok + $tunjangan) - $potongan;

        $salary->update([
            'karyawan_id' => $data['karyawan_id'],
            'bulan' => $data['bulan'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
        ]);

        $salary->load('employee.position');

        return (new SalaryResource($salary))
            ->additional(['message' => 'Data penggajian berhasil diperbarui.']);
    }

    public function destroy(Salary $salary): JsonResponse
    {
        $salary->delete();

        return response()->json([
            'message' => 'Data penggajian berhasil dihapus.',
        ]);
    }
}
