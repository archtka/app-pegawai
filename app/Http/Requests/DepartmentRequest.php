<?php

namespace App\Http\Requests;

use App\Models\Department;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $department = $this->route('department');
        $departmentId = $department instanceof Department ? $department->id : $department;

        return [
            'nama_departemen' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'nama_departemen')->ignore($departmentId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_departemen.required' => 'Nama departemen wajib diisi.',
            'nama_departemen.max' => 'Nama departemen maksimal 100 karakter.',
            'nama_departemen.unique' => 'Nama departemen sudah terdaftar.',
        ];
    }
}
