<?php

namespace App\Http\Requests;

use App\Models\Position;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $position = $this->route('position');
        $positionId = $position instanceof Position ? $position->id : $position;

        return [
            'nama_jabatan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('positions', 'nama_jabatan')->ignore($positionId),
            ],
            'gaji_pokok' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
            'nama_jabatan.unique' => 'Nama jabatan sudah terdaftar.',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
            'gaji_pokok.numeric' => 'Gaji pokok harus berupa angka.',
            'gaji_pokok.min' => 'Gaji pokok tidak boleh negatif.',
        ];
    }
}
