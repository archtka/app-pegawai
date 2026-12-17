@extends('master')

@section('title', 'Daftar Jabatan')
@section('page-title', 'Data Jabatan')

@section('content')
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Jumlah Pegawai</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $pos)
                <tr>
                    <td>{{ $pos->id }}</td>
                    <td>{{ $pos->nama_jabatan }}</td>
                    <td>Rp {{ number_format($pos->gaji_pokok, 0, ',', '.') }}</td>
                    <td>{{ $pos->employees_count ?? 0 }} orang</td>
                    <td class="actions">
                        <a href="{{ route('positions.show', $pos->id) }}" class="action-link">Detail</a>
                        <a href="{{ route('positions.edit', $pos->id) }}" class="action-link">Edit</a>

                        <form action="{{ route('positions.destroy', $pos->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button" onclick="return confirm('Yakin ingin menghapus jabatan ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-cell">Belum ada data jabatan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $positions->links('components.pagination') }}

    <div class="table-footer">
        <a href="{{ route('positions.create') }}" class="btn btn-primary">
            + Tambah Jabatan
        </a>
    </div>
@endsection
