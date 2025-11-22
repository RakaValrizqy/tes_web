@extends('app')

@section('title', 'Daftar TP')

@section('content')
    <h1 class="mb-4">Daftar TP</h1>

    <a href="{{ route('tps.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah TP Baru
    </a>

    @if ($tps->count() > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Sub Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal Post</th>
                    <th>Deadline</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tps as $tp)
                    <tr>
                        <td>{{ $tp->judul }}</td>
                        <td>{{ $tp->sub_judul }}</td>
                        <td>{{ $tp->kategori }}</td>
                        <td>{{ $tp->tanggal_post }}</td>
                        <td>{{ $tp->deadline_tp }}</td>
                        <td>{{ $tp->deskripsi }}</td>
                        <td>
                            <a href="{{ route('tps.edit', $tp->id) }}" class="btn btn-warning btn-sm me-2">Ubah</a>
                            <form action="{{ route('tps.destroy', $tp->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus TP ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning" role="alert">
            Belum ada data produk.
        </div>
    @endif
@endsection
