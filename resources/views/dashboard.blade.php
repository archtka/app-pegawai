@extends('master')

@section('title', 'Dashboard HR - App Pegawai')
@section('page-title', 'Dashboard HR')

@section('content')
    {{-- Kartu Ringkasan KPI --}}
    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">Pegawai Aktif</span>
            <strong class="kpi-value">{{ $activeEmployees }}</strong>
            <span class="kpi-sub">dari {{ $totalEmployees }} total pegawai</span>
        </div>

        <div class="kpi-card">
            <span class="kpi-label">Struktur Organisasi</span>
            <strong class="kpi-value">{{ $totalDepartments }}</strong>
            <span class="kpi-sub">Departemen &middot; {{ $totalPositions }} Jabatan</span>
        </div>

        <div class="kpi-card">
            <span class="kpi-label">Absensi Hari Ini</span>
            <strong class="kpi-value">{{ $todayPresent }}</strong>
            <span class="kpi-sub">Hadir &middot; {{ $todayAbsentOrLeave }} Izin/Sakit/Alpha</span>
        </div>

        <div class="kpi-card kpi-card-accent">
            <span class="kpi-label">Payroll ({{ $currentMonth }})</span>
            <strong class="kpi-value kpi-value-money">Rp {{ number_format($monthlyPayroll, 0, ',', '.') }}</strong>
            <span class="kpi-sub">Total gaji tercatat bulan ini</span>
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="quick-actions">
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Tambah Pegawai</a>
        <a href="{{ route('attendances.create') }}" class="btn btn-secondary">+ Catat Absensi</a>
        <a href="{{ route('salaries.create') }}" class="btn btn-secondary">+ Input Gaji</a>
    </div>

    {{-- Tabel Ringkas 5 Pegawai Terbaru --}}
    <div class="section-header">
        <h3>Pegawai Terbaru</h3>
        <a href="{{ route('employees.index') }}" class="action-link">Lihat Semua &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentEmployees as $employee)
                <tr>
                    <td>
                        <a href="{{ route('employees.show', $employee->id) }}" class="action-link" style="margin: 0;">
                            {{ $employee->nama_lengkap }}
                        </a>
                    </td>
                    <td>{{ $employee->department->nama_departemen ?? '-' }}</td>
                    <td>{{ $employee->position->nama_jabatan ?? '-' }}</td>
                    <td>{{ $employee->tanggal_masuk?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $employee->status }}">{{ ucfirst($employee->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-cell">Belum ada data pegawai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
