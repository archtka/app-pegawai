<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'karyawan_id' => $this->karyawan_id,
            'tanggal' => $this->tanggal?->format('Y-m-d'),
            'waktu_masuk' => $this->waktu_masuk ? substr($this->waktu_masuk, 0, 5) : null,
            'waktu_keluar' => $this->waktu_keluar ? substr($this->waktu_keluar, 0, 5) : null,
            'status_absensi' => $this->status_absensi,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
