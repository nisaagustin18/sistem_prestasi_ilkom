@extends('layout')

@section('content')
    @php
        $user = auth()->user();

        // Setiap kartu: [angka, ikon, kelas warna, tujuan saat diklik]
        if ($user->role === 'admin') {
            $kartu = [
                'Total prestasi' => [\App\Models\Prestasi::count(), 'trophy', '', route('admin.prestasi.index')],
                'Menunggu verifikasi' => [\App\Models\Prestasi::where('status', 'menunggu')->count(), 'hourglass-split', 'ikon-menunggu', route('admin.prestasi.index')],
                'Mahasiswa' => [\App\Models\Mahasiswa::count(), 'people', '', route('admin.pengguna.index', 'mahasiswa')],
                'Dosen' => [\App\Models\Dosen::count(), 'person-badge', '', route('admin.pengguna.index', 'dosen')],
            ];
            $terbaru = \App\Models\Prestasi::with(['mahasiswa.user'])->latest()->take(5)->get();
            $judulTerbaru = 'Prestasi terbaru';
        } elseif ($user->role === 'dosen') {
            $kartu = [
                'Menunggu verifikasi' => [\App\Models\Prestasi::where('status', 'menunggu')->count(), 'hourglass-split', 'ikon-menunggu', route('dosen.verifikasi.index', ['status' => 'menunggu'])],
                'Disetujui' => [\App\Models\Prestasi::where('status', 'disetujui')->count(), 'patch-check', 'ikon-disetujui', route('dosen.verifikasi.index', ['status' => 'disetujui'])],
                'Perlu perbaikan' => [\App\Models\Prestasi::where('status', 'perbaikan')->count(), 'pencil-square', 'ikon-perbaikan', route('dosen.verifikasi.index', ['status' => 'perbaikan'])],
            ];
            $terbaru = \App\Models\Prestasi::with(['mahasiswa.user'])->where('status', 'menunggu')->latest()->take(5)->get();
            $judulTerbaru = 'Menunggu verifikasi Anda';
        } else {
            $milik = \App\Models\Prestasi::where('mahasiswa_id', $user->mahasiswa?->id);
            $daftar = route('mahasiswa.prestasi.index');
            $kartu = [
                'Prestasi saya' => [(clone $milik)->count(), 'trophy', '', $daftar],
                'Menunggu' => [(clone $milik)->where('status', 'menunggu')->count(), 'hourglass-split', 'ikon-menunggu', $daftar.'?status=menunggu'],
                'Disetujui' => [(clone $milik)->where('status', 'disetujui')->count(), 'patch-check', 'ikon-disetujui', $daftar.'?status=disetujui'],
                'Perlu perbaikan' => [(clone $milik)->where('status', 'perbaikan')->count(), 'pencil-square', 'ikon-perbaikan', $daftar.'?status=perbaikan'],
            ];
            $terbaru = (clone $milik)->latest()->take(5)->get();
            $judulTerbaru = 'Prestasi terbaru saya';
        }

        $kutipan = match ($user->role) {
            'admin' => 'Data yang rapi membuat setiap prestasi mudah ditemukan dan dihargai.',
            'dosen' => 'Setiap prestasi yang Anda verifikasi adalah cerita perjuangan mahasiswa.',
            default => 'Langkah kecil hari ini bisa jadi prestasi besar esok hari.',
        };

        $label = match ($user->role) {
            'admin' => ['shield-check' => 'Admin Prodi'],
            'dosen' => [
                'mortarboard' => 'Dosen ' . $user->dosen?->prodi,
                'person-badge' => $user->dosen?->nip ? 'NIP ' . $user->dosen->nip : null,
            ],
            default => [
                'mortarboard' => 'Mahasiswa ' . $user->mahasiswa?->prodi,
                'person-badge' => $user->mahasiswa?->nim ? 'NIM ' . $user->mahasiswa->nim : null,
            ],
        };

        $ikonStatus = ['menunggu' => 'hourglass-split', 'disetujui' => 'patch-check', 'perbaikan' => 'pencil-square'];
        $teksStatus = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'perbaikan' => 'Perlu perbaikan'];
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&display=swap');
        .hero .kutipan { font: italic 600 1.3rem/1.4 'Playfair Display', Georgia, serif; color: #b8860b; max-width: 36rem; }
        .hero .identitas { border: 1px solid rgba(163, 45, 79, .35); background: rgba(255,255,255,.55); border-radius: 2rem; padding: .3rem .9rem; font-size: .85rem; }
        a.kartu-stat { text-decoration: none; color: inherit; display: block; height: 100%; transition: transform .15s, box-shadow .15s; }
        a.kartu-stat:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(163,45,79,.14); }
        .kosong { text-align: center; padding: 2.5rem 1.5rem; }
        .kosong .besar { width: 84px; height: 84px; border-radius: 1.6rem; background: var(--pink); display: grid; place-items: center; font-size: 2.6rem; margin: 0 auto 1rem; color: var(--mar); }
        .langkah { display: flex; gap: .8rem; padding: .75rem 0; border-bottom: 1px solid #f6e6ea; align-items: center; }
        .langkah:last-child { border: 0; }
        .langkah b { width: 28px; height: 28px; border-radius: 50%; background: var(--mar); color: #fff; display: grid; place-items: center; font-size: .8rem; flex-shrink: 0; }
        .baris-terbaru { display: flex; gap: 1rem; align-items: center; justify-content: space-between; padding: .8rem 0; border-bottom: 1px solid #f6e6ea; }
        .baris-terbaru:last-child { border: 0; }
    </style>

    <div class="hero mb-4">
        <h1 class="mb-2">Halo, {{ $user->name }}!</h1>
        <p class="kutipan mb-3">{{ $kutipan }}</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach (array_filter($label) as $ikonLabel => $teks)
                <span class="identitas"><i class="bi bi-{{ $ikonLabel }} me-1"></i> {{ $teks }}</span>
            @endforeach
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($kartu as $judul => [$jumlah, $ikon, $warna, $url])
            <div class="col-6 col-xl-{{ count($kartu) === 3 ? 4 : 3 }}">
                <a href="{{ $url }}" class="kartu-stat">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="ikon {{ $warna }}"><i class="bi bi-{{ $ikon }}"></i></div>
                            <div>
                                <div class="h3 fw-bold mb-0">{{ $jumlah }}</div>
                                <div class="text-muted small">{{ $judul }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    @if ($terbaru->isEmpty())
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card h-100 kosong">
                    <div class="besar"><i class="bi bi-{{ $user->role === 'mahasiswa' ? 'award' : 'inbox' }}"></i></div>
                    @if ($user->role === 'mahasiswa')
                        <h2 class="h5 fw-bold">Belum ada prestasi tercatat</h2>
                        <p class="text-muted mb-3">Lomba, beasiswa, atau sertifikat — catat yang pertama dan biarkan dosen memverifikasinya.</p>
                        <div><a class="btn btn-primary" href="{{ route('mahasiswa.prestasi.create') }}"><i class="bi bi-plus-lg"></i> Tambah Prestasi</a></div>
                    @elseif ($user->role === 'dosen')
                        <h2 class="h5 fw-bold">Semua sudah diperiksa</h2>
                        <p class="text-muted mb-0">Belum ada prestasi yang menunggu verifikasi Anda.</p>
                    @else
                        <h2 class="h5 fw-bold">Belum ada data prestasi</h2>
                        <p class="text-muted mb-0">Prestasi yang diajukan mahasiswa akan muncul di sini.</p>
                    @endif
                </div>
            </div>
            @if ($user->role === 'mahasiswa')
                <div class="col-lg-5">
                    <div class="card h-100"><div class="card-body p-4">
                        <h2 class="h6 fw-bold mb-2">Cara kerjanya</h2>
                        <div class="langkah"><b>1</b><span>Isi data prestasi dan unggah bukti</span></div>
                        <div class="langkah"><b>2</b><span>Dosen memverifikasi pengajuanmu</span></div>
                        <div class="langkah"><b>3</b><span>Disetujui — tampil di rekap prodi 🎉</span></div>
                    </div></div>
                </div>
            @endif
        </div>
    @else
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2">{{ $judulTerbaru }}</h2>
                @foreach ($terbaru as $p)
                    <div class="baris-terbaru">
                        <div style="min-width: 0">
                            <div class="fw-semibold text-truncate">{{ $p->nama_prestasi }}</div>
                            <div class="text-muted small text-truncate">
                                @if ($user->role !== 'mahasiswa') {{ $p->mahasiswa->user->name }} · @endif
                                {{ $p->nama_kegiatan }} · {{ \Carbon\Carbon::parse($p->tanggal_perolehan)->translatedFormat('d M Y') }}
                            </div>
                        </div>
                        <span class="lencana lencana-{{ $p->status }}"><i class="bi bi-{{ $ikonStatus[$p->status] }}"></i> {{ $teksStatus[$p->status] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection