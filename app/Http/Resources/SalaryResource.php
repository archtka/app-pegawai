<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'karyawan_id' => $this->karyawan_id,
            'bulan' => $this->bulan,
            'gaji_pokok' => (float) $this->gaji_pokok,
            'tunjangan' => (float) $this->tunjangan,
            'potongan' => (float) $this->potongan,
            'total_gaji' => (float) $this->total_gaji,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
