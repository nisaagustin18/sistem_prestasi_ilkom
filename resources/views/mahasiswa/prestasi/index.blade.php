@extends('layout')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">Prestasi Saya</h1>
        <a class="btn btn-primary" href="{{ route('mahasiswa.prestasi.create') }}">Tambah</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped bg-white align-middle">
            <thead>
                <tr><th>Prestasi</th><th>Kategori</th><th>Tingkat</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td>{{ $p->nama_prestasi }}<br><small class="text-muted">{{ $p->nama_kegiatan }}</small></td>
                        <td>{{ $p->kategori->nama }}</td>
                        <td>{{ $p->tingkat->nama }}</td>
                        <td>
                            @foreach ($p->bukti as $b)
                                <a href="{{ route('bukti.lihat', $b->id) }}" target="_blank">{{ $b->nama_file }}</a><br>
                            @endforeach
                        </td>
                        <td>
                            {{ ucfirst($p->status) }}
                            @if ($p->status === 'perbaikan')
                                <br><small class="text-danger">{{ $p->verifikasi->last()?->catatan }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($p->status !== 'disetujui')
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('mahasiswa.prestasi.edit', $p->id) }}">Ubah</a>
                                <form method="POST" action="{{ route('mahasiswa.prestasi.destroy', $p->id) }}" class="d-inline" onsubmit="return confirm('Hapus prestasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada prestasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection