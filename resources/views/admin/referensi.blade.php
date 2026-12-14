@extends('layout')

@section('content')
    <h1 class="h4 mb-3">Data {{ $judul }} Prestasi</h1>

    <form method="POST" action="{{ route("$rute.store") }}" class="input-group mb-3">
        @csrf
        <input class="form-control" name="nama" placeholder="Nama {{ strtolower($judul) }} baru" required>
        <button class="btn btn-primary">Tambah</button>
    </form>

    <ul class="list-group">
        @forelse ($data as $item)
            <li class="list-group-item d-flex gap-2">
                <form method="POST" action="{{ route("$rute.update", $item->id) }}" class="input-group">
                    @csrf
                    @method('PUT')
                    <input class="form-control" name="nama" value="{{ $item->nama }}" required>
                    <span class="input-group-text">{{ $item->prestasi_count }} prestasi</span>
                    <button class="btn btn-outline-primary">Simpan</button>
                </form>
                <form method="POST" action="{{ route("$rute.destroy", $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Hapus</button>
                </form>
            </li>
        @empty
            <li class="list-group-item">Belum ada data.</li>
        @endforelse
    </ul>
@endsection