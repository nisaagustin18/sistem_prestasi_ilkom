@extends('layout')

@section('content')
    <h1 class="h4 mb-3">Prestasi Mahasiswa</h1>
    @include('laporan.filter')
    <div class="table-responsive">
        <table class="table table-striped bg-white">
            <thead>
                <tr><th>Nama</th><th>Prodi</th><th>Prestasi</th><th>Kegiatan</th><th>Kategori</th><th>Tingkat</th></tr>
            </thead>
            <tbody>
                @forelse ($prestasi as $p)
                    <tr>
                        <td>{{ $p->mahasiswa->user->name }}</td>
                        <td>{{ $p->mahasiswa->prodi }}</td>
                        <td>{{ $p->nama_prestasi }}</td>
                        <td>{{ $p->nama_kegiatan }}</td>
                        <td>{{ $p->kategori->nama }}</td>
                        <td>{{ $p->tingkat->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada prestasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection