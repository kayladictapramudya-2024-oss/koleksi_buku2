@extends('layouts.admin')

@section('title', 'Data Kategori')

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Data Kategori</h4>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tombol Tambah HANYA untuk Admin --}}
        @if(auth()->check() && auth()->user()->role == 'admin')
            <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">
                Tambah Kategori
            </a>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>

                    {{-- Kolom Aksi hanya muncul untuk Admin --}}
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <th width="200">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $k)
                <tr>
                    <td>{{ $k->idkategori }}</td>
                    <td>{{ $k->nama_kategori }}</td>

                    {{-- Isi kolom aksi hanya untuk Admin --}}
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <td>
                            <a href="{{ route('kategori.edit', $k->idkategori) }}" 
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('kategori.destroy', $k->idkategori) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role == 'admin' ? 3 : 2 }}" class="text-center">
                        Data kategori belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
