<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryRequest;
use App\Models\Employee;
use App\Models\Salary;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::with(['employee.position'])
            ->latest('bulan')
            ->latest('id')
            ->paginate(10);

        return view('salaries.index', compact('salaries'));
    }

    public function create()
    {
        $employees = Employee::with('position')
            ->orderBy('nama_lengkap')
            ->get();

        return view('salaries.create', compact('employees'));
    }

    public function store(SalaryRequest $request)
    {
        $data = $request->validated();
        $employee = Employee::with('position')->findOrFail($data['karyawan_id']);

        $gajiPokok = (float) $employee->position->gaji_pokok;
        $tunjangan = (float) $data['tunjangan'];
        $potongan = (float) $data['potongan'];
        $totalGaji = ($gajiPokok + $tunjangan) - $potongan;

        Salary::create([
            'karyawan_id' => $data['karyawan_id'],
            'bulan' => $data['bulan'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
        ]);

        return redirect()->route('salaries.index')
            ->with('success', 'Data penggajian berhasil ditambahkan.');
    }

    public function show(Salary $salary)
    {
        $salary->load('employee.position');

        return view('salaries.show', compact('salary'));
    }

    public function edit(Salary $salary)
    {
        $employees = Employee::with('position')
            ->orderBy('nama_lengkap')
            ->get();

        return view('salaries.edit', compact('salary', 'employees'));
    }

    public function update(SalaryRequest $request, Salary $salary)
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

        return redirect()->route('salaries.index')
            ->with('success', 'Data penggajian berhasil diperbarui.');
    }

    public function destroy(Salary $salary)
    {
        $salary->delete();

        return redirect()->route('salaries.index')
            ->with('success', 'Data penggajian berhasil dihapus.');
    }
}
