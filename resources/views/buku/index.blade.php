@extends('layouts.admin')

@section('title', 'Data Buku')

@section('style')
{{-- Style khusus halaman buku (jika diperlukan) --}}
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Data Buku</h4>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tombol Tambah Buku hanya untuk Admin --}}
        @if(auth()->user()->role == 'admin')
            <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
                Tambah Buku
            </a>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buku as $b)
                <tr>
                    <td>{{ $b->idbuku }}</td>
                    <td>{{ $b->kode }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->pengarang }}</td>
                    <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                    <td>

                        {{-- Jika Admin --}}
                        @if(auth()->user()->role == 'admin')

                            <a href="{{ route('buku.edit', $b->idbuku) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('buku.destroy', $b->idbuku) }}"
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

                        {{-- Jika User Biasa --}}
                        @else
                            <span class="text-muted">View Only</span>
                        @endif

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Data buku belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection

@section('script')
{{-- Javascript khusus halaman buku (jika diperlukan) --}}
@endsection
