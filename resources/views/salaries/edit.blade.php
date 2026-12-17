@extends('master')

@section('title', 'Edit Gaji Karyawan')
@section('page-title', 'Form Edit Gaji')

@section('content')
<form action="{{ route('salaries.update', $salary->id) }}" method="POST" data-salary-form>
    @csrf
    @method('PUT')

    <div class="form-grid">
        <div class="form-group form-group-full">
            <label for="karyawan_id" class="form-label">Nama Karyawan</label>
            <select id="karyawan_id" name="karyawan_id" class="form-control" required>
                <option value="" data-gaji-pokok="0">Pilih Karyawan</option>
                @foreach($employees as $employee)
                    <option
                        value="{{ $employee->id }}"
                        data-gaji-pokok="{{ (float) ($employee->position->gaji_pokok ?? 0) }}"
                        {{ old('karyawan_id', $salary->karyawan_id) == $employee->id ? 'selected' : '' }}
                    >
                        {{ $employee->nama_lengkap }} — {{ $employee->position->nama_jabatan ?? 'Tanpa Jabatan' }} (Gaji Pokok: Rp {{ number_format($employee->position->gaji_pokok ?? 0, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="bulan" class="form-label">Bulan Penggajian</label>
            <input type="month" id="bulan" name="bulan" class="form-control" value="{{ old('bulan', $salary->bulan) }}" required>
        </div>

        <div class="form-group">
            <label for="tunjangan" class="form-label">Tunjangan (Rp)</label>
            <input type="number" id="tunjangan" name="tunjangan" class="form-control" value="{{ old('tunjangan', (int) $salary->tunjangan) }}" required step="1" min="0">
        </div>

        <div class="form-group form-group-full">
            <label for="potongan" class="form-label">Potongan (Rp)</label>
            <input type="number" id="potongan" name="potongan" class="form-control" value="{{ old('potongan', (int) $salary->potongan) }}" required step="1" min="0">
        </div>

        {{-- Pratinjau Kalkulasi Gaji Live (dihitung ulang di server saat disimpan) --}}
        <div class="salary-preview-box">
            <div class="salary-preview-title">Pratinjau Perhitungan Gaji (Live)</div>
            <div class="salary-preview-grid">
                <div class="salary-preview-item">
                    <span>Gaji Pokok</span>
                    <strong data-preview-base>Rp 0</strong>
                </div>
                <div class="salary-preview-item">
                    <span>Tunjangan</span>
                    <strong data-preview-allowance>Rp 0</strong>
                </div>
                <div class="salary-preview-item">
                    <span>Potongan</span>
                    <strong data-preview-deduction>Rp 0</strong>
                </div>
                <div class="salary-preview-item">
                    <span>Estimasi Total Gaji</span>
                    <strong data-preview-total>Rp 0</strong>
                </div>
            </div>
            <div class="salary-preview-warning" data-preview-warning hidden>
                Potongan melebihi jumlah gaji pokok dan tunjangan. Silakan periksa kembali angkanya.
            </div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('salaries.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update Gaji</button>
    </div>
</form>
@endsection
