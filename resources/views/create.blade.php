@extends('app')

@section('title', 'Tambah TP Baru')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">Tambah Produk Baru</h1>
            <form action="{{ route('tps.store') }}" method="POST">
                <form action="" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul TP</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" required>
                </div>
                
                <div class="mb-3">
                    <label for="judul" class="form-label">Sub Judul</label>
                    <input type="text" class="form-control @error('sub_judul') is-invalid @enderror" id="sub_judul" name="sub_judul" required>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                </div>

                <div class="mb-3">
                    <label for="deadline_tp" class="form-label">Deadline</label>
                    <input type="date" class="form-control @error('deadline_tp') is-invalid @enderror" id="deadline_tp" name="deadline_tp" required>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <input type="text" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('tps.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection