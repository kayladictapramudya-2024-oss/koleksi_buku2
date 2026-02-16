@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('style')
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Edit Kategori</h4>

        <form action="{{ route('kategori.update', $kategori->idkategori) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori"
                       value="{{ $kategori->nama_kategori }}"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light">Kembali</a>
        </form>

    </div>
</div>
@endsection

@section('script')
@endsection
