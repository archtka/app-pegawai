<?php

namespace App\Http\Requests;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'waktu_masuk' => $this->normalizeTime($this->input('waktu_masuk')),
            'waktu_keluar' => $this->normalizeTime($this->input('waktu_keluar')),
        ]);
    }

    private function normalizeTime(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $trimmed = trim((string) $value);

        // MySQL TIME returns HH:MM:SS; normalize to HH:MM so HTML time inputs and edits validate cleanly
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $trimmed) === 1) {
            return substr($trimmed, 0, 5);
        }

        return $trimmed;
    }

    public function rules(): array
    {
        $waktuKeluarRules = ['nullable', 'date_format:H:i'];
        if ($this->filled('waktu_masuk')) {
            $waktuKeluarRules[] = 'after_or_equal:waktu_masuk';
        }

        return [
            'karyawan_id' => ['required', 'exists:employees,id'],
            'tanggal' => ['required', 'date'],
            'waktu_masuk' => ['nullable', 'date_format:H:i'],
            'waktu_keluar' => $waktuKeluarRules,
            'status_absensi' => ['required', 'in:hadir,izin,sakit,alpha'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('karyawan_id') || $validator->errors()->has('tanggal')) {
                    return;
                }

                $attendance = $this->route('attendance');
                $attendanceId = $attendance instanceof Attendance ? $attendance->id : $attendance;

                $duplicateExists = Attendance::where('karyawan_id', $this->input('karyawan_id'))
                    ->whereDate('tanggal', $this->input('tanggal'))
                    ->when($attendanceId, fn ($query) => $query->where('id', '!=', $attendanceId))
                    ->exists();

                if ($duplicateExists) {
                    $validator->errors()->add(
                        'tanggal',
                        'Pegawai ini sudah memiliki catatan absensi pada tanggal tersebut.'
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
            'tanggal.required' => 'Tanggal absensi wajib diisi.',
            'waktu_masuk.date_format' => 'Format waktu masuk harus JJ:MM (contoh: 08:00).',
            'waktu_keluar.date_format' => 'Format waktu keluar harus JJ:MM (contoh: 17:00).',
            'waktu_keluar.after_or_equal' => 'Waktu keluar tidak boleh lebih awal dari waktu masuk.',
            'status_absensi.required' => 'Status absensi wajib dipilih.',
            'status_absensi.in' => 'Status absensi harus salah satu dari: hadir, izin, sakit, alpha.',
        ];
    }
}
