
@extends('layout')

@section('content')

<style>
    .hero-beranda {
        min-height: 340px;
        position: relative;
        display: flex;
        align-items: center;
        isolation: isolate;
    }

    .hero-beranda .hero-content {
        position: relative;
        z-index: 2;
        width: 62%;
    }

    .hero-beranda .gedung-isola {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 23%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 0;
        border-radius: 0 24px 24px 0;
        mask-image: linear-gradient(to right, transparent, black 22%);
        -webkit-mask-image: linear-gradient(to right, transparent, black 22%);
    }

    .hero-beranda .dekorasi {
        position: absolute;
        right: 38%;
        top: 35px;
        font-size: 2rem;
        color: #d57ea5;
        z-index: 1;
    }

    .hero-beranda .statistik {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero-beranda .stat-item {
        min-width: 145px;
    }

    .judul-section {
        color: var(--ungu-tua);
        font-weight: 800;
    }

    .filter-box {
        background: white;
        padding: 12px;
        border-radius: 18px;
        box-shadow: 0 7px 25px rgba(105, 76, 160, .08);
        margin-bottom: 22px;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #b2abc2;
    }

    .empty-state i {
        font-size: 3.5rem;
        color: #9e94ad;
        display: block;
        margin-bottom: 12px;
    }

    @media (max-width: 767px) {
        .hero-beranda {
            min-height: 420px;
            align-items: flex-start;
        }

        .hero-beranda .hero-content {
            width: 100%;
        }

        .hero-beranda .gedung-isola {
            width: 80%;
            height: 30%;
            opacity: .22;
            mask-image: linear-gradient(to bottom, black, transparent);
            -webkit-mask-image: linear-gradient(to bottom, black, transparent);
        }

        .hero-beranda .dekorasi {
            display: none;
        }
    }
</style>

<!-- HERO SECTION -->
<div class="hero hero-beranda mb-4">

    <img
        src="{{ asset('images/gedung-isola.jpg') }}"
        class="gedung-isola"
        alt="Gedung Isola Universitas Pendidikan Indonesia"
    >

    <div class="dekorasi">
        <i class="bi bi-stars"></i>
    </div>

    <div class="hero-content">

        <div class="mb-3">
            <span class="badge rounded-pill px-3 py-2"
                  style="background:rgba(255,255,255,.75);color:#7650b5;">
                <i class="bi bi-mortarboard-fill"></i>
                Universitas Pendidikan Indonesia
            </span>
        </div>

        <h1 class="mb-3">
            Prestasi Mahasiswa Ilmu Komputer
        </h1>

        <p class="mb-4" style="color:#5d508a;">
            Bersama meraih prestasi, membangun masa depan
            di dunia teknologi.
        </p>

        <div class="statistik">

            <div class="stat-item">
                <div class="ikon">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <div class="angka">{{ $prestasi->count() }}</div>
                    <small>Prestasi</small>
                </div>
            </div>

            <div class="stat-item">
                <div class="ikon" style="background:#ffe5f5;color:#dc72b8;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="angka">
                        {{ $prestasi->pluck('mahasiswa_id')->unique()->count() }}
                    </div>
                    <small>Mahasiswa</small>
                </div>
            </div>

            <div class="stat-item">
                <div class="ikon" style="background:#e9e3ff;">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <div>
                    <div class="angka">
                        {{ $prestasi->pluck('kategori_id')->unique()->count() }}
                    </div>
                    <small>Kategori</small>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- FILTER -->
<div class="mb-3">
    <h5 class="judul-section mb-3">
        <i class="bi bi-search"></i>
        Temukan Prestasi Mahasiswa
    </h5>

    @include('laporan.filter')
</div>

<!-- TABEL PRESTASI -->
<div class="table-responsive">

    <table class="table table-hover align-middle">

        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Prestasi</th>
                <th>Kategori</th>
                <th>Tingkat</th>
                <th>QR</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($prestasi as $p)

                <tr>
                    <td>
                        <div class="fw-bold">
                            {{ $p->mahasiswa->user->name }}
                        </div>
                        <small class="text-muted">
                            {{ $p->mahasiswa->prodi }}
                        </small>
                    </td>

                    <td>
                        <div class="fw-semibold">
                            {{ $p->nama_prestasi }}
                        </div>
                        <small class="text-muted">
                            {{ $p->nama_kegiatan }}
                        </small>
                    </td>

                    <td>
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#eee4ff;color:#7650b5;">
                            {{ $p->kategori->nama }}
                        </span>
                    </td>

                    <td>
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#ffe8f5;color:#c35b9d;">
                            {{ $p->tingkat->nama }}
                        </span>
                    </td>

                    <td>
                        <a class="btn btn-sm btn-outline-primary"
                           href="{{ route('qr', $p->id) }}"
                           target="_blank">
                            <i class="bi bi-qr-code"></i>
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-trophy"></i>
                            <h6 class="fw-bold" style="color:#453576;">
                                Belum ada data prestasi.
                            </h6>
                            <p class="mb-0">
                                Data prestasi mahasiswa akan muncul
                                di sini setelah tersedia.
                            </p>
                        </div>
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>
</div>

@endsection
