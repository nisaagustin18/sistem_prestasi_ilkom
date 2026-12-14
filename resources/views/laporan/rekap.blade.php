@extends('layout')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">Rekapitulasi Prestasi</h1>
        <button class="btn btn-outline-primary d-print-none" onclick="window.print()">Cetak</button>
    </div>

    @include('laporan.filter')

    <p>Total prestasi disetujui: <strong>{{ $data->count() }}</strong></p>

    <div class="row">
        @foreach ($rekap as $judul => $hitungan)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-header">Per {{ $judul }}</div>
                    <ul class="list-group list-group-flush">
                        @forelse ($hitungan as $nama => $jumlah)
                            <li class="list-group-item d-flex justify-content-between"><span>{{ $nama }}</span><strong>{{ $jumlah }}</strong></li>
                        @empty
                            <li class="list-group-item">Tidak ada data.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-striped bg-white">
            <thead>
                <tr><th>Nama</th><th>NIM</th><th>Prestasi</th><th>Kegiatan</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                @foreach ($data as $p)
                    <tr>
                        <td>{{ $p->mahasiswa->user->name }}</td>
                        <td>{{ $p->mahasiswa->nim }}</td>
                        <td>{{ $p->nama_prestasi }}</td>
                        <td>{{ $p->nama_kegiatan }}</td>
                        <td>{{ $p->tanggal_perolehan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection