@extends('master')

@section('title', 'Daftar Departemen')
@section('page-title', 'Data Departemen')

@section('content')
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Departemen</th>
                    <th>Jumlah Pegawai</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                <tr>
                    <td>{{ $dept->id }}</td>
                    <td>{{ $dept->nama_departemen }}</td>
                    <td>{{ $dept->employees_count ?? 0 }} orang</td>
                    <td class="actions">
                        <a href="{{ route('departments.show', $dept->id) }}" class="action-link">Detail</a>
                        <a href="{{ route('departments.edit', $dept->id) }}" class="action-link">Edit</a>

                        <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button" onclick="return confirm('Yakin ingin menghapus departemen ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-cell">Belum ada data departemen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $departments->links('components.pagination') }}

    <div class="table-footer">
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            + Tambah Departemen
        </a>
    </div>
@endsection
