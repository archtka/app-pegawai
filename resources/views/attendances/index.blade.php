@extends('master')

@section('title', 'Daftar Absensi')
@section('page-title', 'Data Absensi')

@section('content')
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Karyawan</th>
                    <th>Tanggal</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->employee->nama_lengkap ?? 'Karyawan Dihapus' }}</td>
                    <td>{{ $att->tanggal?->format('d M Y') ?? '-' }}</td>
                    <td>{{ $att->waktu_masuk ? substr($att->waktu_masuk, 0, 5) : '-' }}</td>
                    <td>{{ $att->waktu_keluar ? substr($att->waktu_keluar, 0, 5) : '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $att->status_absensi }}">{{ ucfirst($att->status_absensi) }}</span>
                    </td>
                    <td class="actions">
                        <a href="{{ route('attendances.show', $att->id) }}" class="action-link">Detail</a>
                        <a href="{{ route('attendances.edit', $att->id) }}" class="action-link">Edit</a>
                        <form action="{{ route('attendances.destroy', $att->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button" onclick="return confirm('Yakin ingin menghapus data absensi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-cell">Belum ada data absensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links('components.pagination') }}

    <div class="table-footer">
        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
            + Tambah Absensi
        </a>
    </div>
@endsection
