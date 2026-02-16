@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Tambah Buku</h4>

        {{-- Error Validation --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kode</label>
                <input type="text"
                       name="kode"
                       class="form-control"
                       value="{{ old('kode') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ old('judul') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Pengarang</label>
                <input type="text"
                       name="pengarang"
                       class="form-control"
                       value="{{ old('pengarang') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="idkategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->idkategori }}"
                            {{ old('idkategori') == $k->idkategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

@endsection
