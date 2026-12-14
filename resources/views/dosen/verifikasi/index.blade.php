@extends('layout')

@section('content')
    <h1 class="h4 mb-3">Verifikasi Prestasi</h1>

    <div class="btn-group mb-3">
        @foreach (['menunggu', 'disetujui', 'perbaikan'] as $s)
            <a class="btn btn-sm {{ $status === $s ? 'btn-primary' : 'btn-outline-primary' }}"
               href="{{ route('dosen.verifikasi.index', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-striped bg-white align-middle">
            <thead>
                <tr><th>Mahasiswa</th><th>Prestasi</th><th>Kategori</th><th>Tingkat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td>{{ $p->mahasiswa->user->name }}<br><small class="text-muted">{{ $p->mahasiswa->nim }}</small></td>
                        <td>{{ $p->nama_prestasi }}<br><small class="text-muted">{{ $p->nama_kegiatan }}</small></td>
                        <td>{{ $p->kategori->nama }}</td>
                        <td>{{ $p->tingkat->nama }}</td>
                        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('dosen.verifikasi.show', $p->id) }}">Periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection