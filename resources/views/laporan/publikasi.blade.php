@extends('layout')

@section('content')
    <h1 class="h4 mb-3">Publikasi Prestasi</h1>
    <div class="table-responsive">
        <table class="table table-striped bg-white align-middle">
            <thead>
                <tr><th>Nama</th><th>Prestasi</th><th>Kegiatan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td>{{ $p->mahasiswa->user->name }}</td>
                        <td>{{ $p->nama_prestasi }}</td>
                        <td>{{ $p->nama_kegiatan }}</td>
                        <td>{{ $p->dipublikasikan ? 'Tampil' : 'Disembunyikan' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.publikasi.update', $p->id) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-sm btn-outline-primary">{{ $p->dipublikasikan ? 'Sembunyikan' : 'Publikasikan' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada prestasi yang disetujui.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection