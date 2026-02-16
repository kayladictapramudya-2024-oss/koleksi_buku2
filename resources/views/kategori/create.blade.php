@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('style')
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Tambah Kategori</h4>

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light">Kembali</a>
        </form>

    </div>
</div>
@endsection

@section('script')
@endsection
