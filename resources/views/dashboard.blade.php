@extends('layout')

@section('content')
    @php
        $user = auth()->user();

        if ($user->role === 'admin') {
            $kartu = [
                'Total prestasi' => \App\Models\Prestasi::count(),
                'Menunggu verifikasi' => \App\Models\Prestasi::where('status', 'menunggu')->count(),
                'Mahasiswa' => \App\Models\Mahasiswa::count(),
                'Dosen' => \App\Models\Dosen::count(),
            ];
        } elseif ($user->role === 'dosen') {
            $kartu = [
                'Menunggu verifikasi' => \App\Models\Prestasi::where('status', 'menunggu')->count(),
                'Disetujui' => \App\Models\Prestasi::where('status', 'disetujui')->count(),
                'Perlu perbaikan' => \App\Models\Prestasi::where('status', 'perbaikan')->count(),
            ];
        } else {
            $milik = \App\Models\Prestasi::where('mahasiswa_id', $user->mahasiswa?->id);
            $kartu = [
                'Prestasi saya' => (clone $milik)->count(),
                'Menunggu' => (clone $milik)->where('status', 'menunggu')->count(),
                'Disetujui' => (clone $milik)->where('status', 'disetujui')->count(),
                'Perlu perbaikan' => (clone $milik)->where('status', 'perbaikan')->count(),
            ];
        }

        $ikon = [
            'Total prestasi' => 'trophy', 'Prestasi saya' => 'trophy',
            'Menunggu verifikasi' => 'hourglass-split', 'Menunggu' => 'hourglass-split',
            'Disetujui' => 'patch-check', 'Perlu perbaikan' => 'pencil-square',
            'Mahasiswa' => 'people', 'Dosen' => 'person-badge',
        ];
    @endphp

    @php
        [$cap, $kutipan] = match ($user->role) {
            'admin' => ['Admin', 'Data yang rapi membuat setiap prestasi mudah ditemukan dan dihargai.'],
            'dosen' => ['Dosen', 'Setiap prestasi yang Anda verifikasi adalah cerita perjuangan mahasiswa.'],
            default => ['Juara', 'Langkah kecil hari ini bisa jadi prestasi besar esok hari.'],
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
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&display=swap');
        .hero-peran { position: relative; overflow: hidden; }
        .hero-peran::after { content: attr(data-cap); position: absolute; right: 1.5rem; bottom: -1.8rem;
            font: italic 600 clamp(5rem, 14vw, 11rem)/1 'Playfair Display', Georgia, serif;
            color: rgba(242, 193, 78, .13); pointer-events: none; }
        .hero-peran .kutipan { font: italic 600 1.35rem/1.4 'Playfair Display', Georgia, serif; color: #F2C14E; max-width: 34rem; }
        .hero-peran .identitas { border: 1px solid rgba(242, 193, 78, .5); border-radius: 2rem; padding: .3rem .9rem; font-size: .85rem; }
    </style>

    <div class="hero hero-peran mb-4" data-cap="{{ $cap }}">
        <h1 class="mb-2">Halo, {{ $user->name }}!</h1>
        <p class="kutipan mb-3">{{ $kutipan }}</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach (array_filter($label) as $ikonLabel => $teks)
                <span class="identitas"><i class="bi bi-{{ $ikonLabel }} me-1"></i> {{ $teks }}</span>
            @endforeach
        </div>
    </div>

    <div class="row g-3">
        @foreach ($kartu as $judul => $jumlah)
            <div class="col-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="ikon"><i class="bi bi-{{ $ikon[$judul] }}"></i></div>
                        <div>
                            <div class="h3 fw-bold mb-0">{{ $jumlah }}</div>
                            <div class="text-muted small">{{ $judul }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection