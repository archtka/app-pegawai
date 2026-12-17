<?php

namespace App\Http\Requests;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SalaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $salary = $this->route('salary');
        $salaryId = $salary instanceof Salary ? $salary->id : $salary;

        return [
            'karyawan_id' => ['required', 'exists:employees,id'],
            'bulan' => [
                'required',
                'date_format:Y-m',
                Rule::unique('salaries', 'bulan')
                    ->where(fn ($query) => $query->where('karyawan_id', $this->input('karyawan_id')))
                    ->ignore($salaryId),
            ],
            'tunjangan' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'potongan' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (
                    $validator->errors()->has('karyawan_id') ||
                    $validator->errors()->has('tunjangan') ||
                    $validator->errors()->has('potongan')
                ) {
                    return;
                }

                $employee = Employee::with('position')->find($this->input('karyawan_id'));
                if (!$employee || !$employee->position) {
                    $validator->errors()->add('karyawan_id', 'Pegawai atau data jabatannya tidak ditemukan.');
                    return;
                }

                $gajiPokok = (float) $employee->position->gaji_pokok;
                $tunjangan = (float) $this->input('tunjangan');
                $potongan = (float) $this->input('potongan');

                if ($potongan > ($gajiPokok + $tunjangan)) {
                    $validator->errors()->add(
                        'potongan',
                        'Potongan tidak boleh melebihi jumlah gaji pokok dan tunjangan.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'karyawan_id.required' => 'Pegawai wajib dipilih.',
            'karyawan_id.exists' => 'Pegawai yang dipilih tidak valid.',
            'bulan.required' => 'Bulan penggajian wajib diisi.',
            'bulan.date_format' => 'Format bulan harus YYYY-MM (contoh: 2026-12).',
            'bulan.unique' => 'Data gaji pegawai ini untuk bulan tersebut sudah tercatat.',
            'tunjangan.required' => 'Tunjangan wajib diisi (isi 0 jika tidak ada).',
            'tunjangan.numeric' => 'Tunjangan harus berupa angka.',
            'tunjangan.min' => 'Tunjangan tidak boleh negatif.',
            'potongan.required' => 'Potongan wajib diisi (isi 0 jika tidak ada).',
            'potongan.numeric' => 'Potongan harus berupa angka.',
            'potongan.min' => 'Potongan tidak boleh negatif.',
        ];
    }
}
