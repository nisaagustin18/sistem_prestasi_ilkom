@extends('layout')

@section('content')
    @php
        $ikonStatus = ['menunggu' => 'hourglass-split', 'disetujui' => 'patch-check', 'perbaikan' => 'pencil-square'];
        $teksStatus = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'perbaikan' => 'Perlu perbaikan'];
        $filter = ['semua' => 'Semua'] + $teksStatus;
    @endphp

    <style>
        .item-prestasi { padding: 1.1rem 1.25rem; margin-bottom: .85rem; }
        .chip { background: var(--pink); color: var(--mar-tua); border-radius: .5rem; padding: .15rem .6rem; font-size: .78rem; font-weight: 600; }
        .tautan-bukti { font-size: .82rem; font-weight: 600; text-decoration: none; }
        .catatan { background: var(--st-merah-bg); color: #8b2323; border-radius: .7rem; padding: .6rem .85rem; font-size: .85rem; margin-top: .7rem; }
        .pil { border: 1px solid var(--pink-2); background: #fff; color: var(--redup); border-radius: 2rem; padding: .4rem 1rem; font-size: .85rem; font-weight: 600; }
        .pil.aktif { background: var(--mar); border-color: var(--mar); color: #fff; }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h4 mb-0">Prestasi Saya</h1>
        <a class="btn btn-primary" href="{{ route('mahasiswa.prestasi.create') }}"><i class="bi bi-plus-lg"></i> Tambah Prestasi</a>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <div class="flex-grow-1" style="min-width: 220px">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama prestasi atau kegiatan…">
        </div>
        <div class="d-flex flex-wrap gap-2" id="filter-status">
            @foreach ($filter as $kunci => $teks)
                <button type="button" class="pil {{ $kunci === 'semua' ? 'aktif' : '' }}" data-status="{{ $kunci }}">{{ $teks }}</button>
            @endforeach
        </div>
    </div>

    <div id="daftar">
        @forelse ($data as $p)
            <div class="card item-prestasi" data-status="{{ $p->status }}" data-teks="{{ \Illuminate\Support\Str::lower($p->nama_prestasi.' '.$p->nama_kegiatan) }}">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div style="min-width: 0; flex: 1 1 260px">
                        <div class="fw-bold fs-6">{{ $p->nama_prestasi }}</div>
                        <div class="text-muted small">{{ $p->nama_kegiatan }} · {{ \Carbon\Carbon::parse($p->tanggal_perolehan)->translatedFormat('d M Y') }}</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <span class="chip">{{ $p->kategori->nama }}</span>
                            <span class="chip">{{ $p->tingkat->nama }}</span>
                            @foreach ($p->bukti as $b)
                                <a class="tautan-bukti" href="{{ route('bukti.lihat', $b->id) }}" target="_blank"><i class="bi bi-paperclip"></i> {{ $b->nama_file }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="lencana lencana-{{ $p->status }}"><i class="bi bi-{{ $ikonStatus[$p->status] }}"></i> {{ $teksStatus[$p->status] }}</span>
                        @if ($p->status !== 'disetujui')
                            <a class="btn btn-ikon" href="{{ route('mahasiswa.prestasi.edit', $p->id) }}" title="Ubah"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-ikon bahaya" title="Hapus"
                                data-bs-toggle="modal" data-bs-target="#modal-hapus"
                                data-aksi="{{ route('mahasiswa.prestasi.destroy', $p->id) }}"
                                data-nama="{{ $p->nama_prestasi }}"><i class="bi bi-trash"></i></button>
                        @endif
                    </div>
                </div>
                @if ($p->status === 'perbaikan' && $p->verifikasi->last()?->catatan)
                    <div class="catatan">
                        <b>Catatan dosen:</b> {{ $p->verifikasi->last()->catatan }}
                        <a class="fw-bold ms-1" href="{{ route('mahasiswa.prestasi.edit', $p->id) }}">Perbaiki sekarang →</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="card text-center p-5">
                <div class="ikon mx-auto mb-3" style="width:72px;height:72px;font-size:2rem"><i class="bi bi-award"></i></div>
                <h2 class="h5 fw-bold">Belum ada prestasi</h2>
                <p class="text-muted">Catat prestasi pertamamu — lomba, beasiswa, atau sertifikat.</p>
                <div><a class="btn btn-primary" href="{{ route('mahasiswa.prestasi.create') }}"><i class="bi bi-plus-lg"></i> Tambah Prestasi</a></div>
            </div>
        @endforelse
    </div>

    <div id="tidak-ada" class="card text-center p-4 text-muted" hidden>Tidak ada prestasi yang cocok dengan pencarian.</div>

    {{-- Konfirmasi hapus --}}
    <div class="modal fade" id="modal-hapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content" style="border-radius: 1.1rem; border: 0">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="ikon ikon-perbaikan mx-auto mb-3" style="width:64px;height:64px;font-size:1.8rem"><i class="bi bi-trash"></i></div>
                    <h2 class="h5 fw-bold">Hapus prestasi ini?</h2>
                    <p class="text-muted mb-4"><span id="nama-hapus"></span><br>Berkas bukti juga ikut terhapus dan tidak bisa dikembalikan.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-danger">Ya, hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const item = [...document.querySelectorAll('.item-prestasi')];
            const cari = document.getElementById('cari');
            const pil = [...document.querySelectorAll('#filter-status .pil')];
            const kosong = document.getElementById('tidak-ada');
            let status = new URLSearchParams(location.search).get('status') || 'semua';
            if (!pil.some(p => p.dataset.status === status)) status = 'semua';

            function terapkan() {
                const kata = cari.value.trim().toLowerCase();
                let tampil = 0;
                item.forEach(el => {
                    const cocok = (status === 'semua' || el.dataset.status === status) && el.dataset.teks.includes(kata);
                    el.hidden = !cocok;
                    if (cocok) tampil++;
                });
                pil.forEach(p => p.classList.toggle('aktif', p.dataset.status === status));
                kosong.hidden = !item.length || tampil > 0;
            }

            pil.forEach(p => p.addEventListener('click', () => { status = p.dataset.status; terapkan(); }));
            cari.addEventListener('input', terapkan);
            terapkan();

            document.getElementById('modal-hapus').addEventListener('show.bs.modal', e => {
                e.currentTarget.querySelector('form').action = e.relatedTarget.dataset.aksi;
                document.getElementById('nama-hapus').textContent = e.relatedTarget.dataset.nama;
            });
        })();
    </script>
@endsection