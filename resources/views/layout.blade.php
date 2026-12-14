<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prestasi Mahasiswa Ilkom UPI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --merah: #A83250;
            --merah-tua: #76243D;
            --merah-muda: #D46B86;
            --blush: #F0CED8;
            --latar: #FFF7F9;
            --teks: #49343C;
            --border: #F0DDE2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--latar);
            color: var(--teks);
        }

        h1, h2, h3, h4 {
            font-weight: 800;
            letter-spacing: -.03em;
        }

        /* NAVBAR */
        .atas {
            background: linear-gradient(100deg, #76243D, #A83250);
            padding: 13px 0;
            box-shadow: 0 3px 15px rgba(168, 50, 80, .12);
        }

        .merek {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .merek img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
        }

        .merek i {
            color: #F0CED8;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #76243D, #A83250);
            flex-shrink: 0;
        }

        .sidebar .menu a {
            display: flex;
            align-items: center;
            gap: .8rem;
            padding: .8rem 1rem;
            margin-bottom: 5px;
            border-radius: 12px;
            color: #F9E8ED;
            text-decoration: none;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar .menu a:hover {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .sidebar .menu a.aktif {
            background: #F0CED8;
            color: #76243D;
        }

        /* MAIN */
        main {
            min-height: 100vh;
        }

        /* CARD */
        .card {
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(168, 50, 80, .06);
        }

        /* TABLE */
        .table-responsive {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(168, 50, 80, .06);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #F0CED8;
            color: #76243D;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: 1.1rem;
            border: none;
            white-space: nowrap;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #F6E8EC;
        }

        .table tbody tr:hover {
            background: #FFF7F9;
        }

        /* BUTTON */
        .btn {
            border-radius: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary {
            --bs-btn-bg: #A83250;
            --bs-btn-border-color: #A83250;
            --bs-btn-hover-bg: #76243D;
            --bs-btn-hover-border-color: #76243D;
        }

        .btn-outline-primary {
            --bs-btn-color: #A83250;
            --bs-btn-border-color: #DDA7B5;
            --bs-btn-hover-bg: #A83250;
            --bs-btn-hover-border-color: #A83250;
        }

        .btn-light {
            color: #76243D;
        }

        /* INPUT */
        .form-control,
        .form-select {
            border: 1px solid #EBD5DC;
            border-radius: 12px;
            padding: .75rem .9rem;
            color: var(--teks);
            background-color: white;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #D46B86;
            box-shadow: 0 0 0 .2rem rgba(212, 107, 134, .15);
        }

        .text-primary {
            color: #A83250 !important;
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 2.0rem;
            background: linear-gradient(
                110deg,
                #FFF0F3 0%,
                #F0CED8 55%,
                #DFA4B5 100%
            );
            color: #76243D;
            box-shadow: 0 12px 35px rgba(168, 50, 80, .10);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.3);
            right: 35%;
            top: -150px;
        }

        .hero h1 {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            line-height: 1.15;
        }

        .hero .angka {
            font-size: 1.9rem;
            font-weight: 800;
            color: #A83250;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,.85);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 16px;
            padding: 12px 16px;
            min-width: 145px;
        }

        .ikon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #F0CED8;
            color: #A83250;
            font-size: 1.3rem;
        }

        /* ALERT */
        .alert {
            border: none;
            border-radius: 13px;
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .hero {
                padding: 1.5rem;
            }

            .stat-item {
                min-width: 125px;
            }
        }

        @media print {
            .sidebar, .atas {
                display: none !important;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

@auth
    @php
        $menu = [
            'admin' => [
                ['Admin', 'shield-lock', route('admin.pengguna.index', 'admin')],
                ['Mahasiswa', 'people', route('admin.pengguna.index', 'mahasiswa')],
                ['Dosen', 'person-badge', route('admin.pengguna.index', 'dosen')],
                ['Kategori', 'tags', route('admin.kategori.index')],
                ['Tingkat', 'bar-chart-steps', route('admin.tingkat.index')],
                ['Prestasi', 'trophy', route('admin.prestasi.index')],
                ['Publikasi', 'megaphone', route('admin.publikasi.index')],
                ['Rekapitulasi', 'pie-chart', route('rekap')],
            ],
            'dosen' => [
                ['Verifikasi Prestasi', 'patch-check', route('dosen.verifikasi.index')],
                ['Rekapitulasi', 'pie-chart', route('rekap')],
            ],
            'mahasiswa' => [
                ['Prestasi Saya', 'trophy', route('mahasiswa.prestasi.index')],
            ],
        ][auth()->user()->role];

        array_unshift($menu, [
            'Dashboard',
            'grid',
            route(auth()->user()->role.'.dashboard')
        ]);
    @endphp

    <div class="d-md-flex">
        <aside class="sidebar p-3 d-flex flex-column">

            <a class="merek mb-4 px-2" href="{{ route('home') }}">
                <i class="bi bi-trophy-fill"></i>
                Prestasi Ilmu Komputer
            </a>

            <nav class="menu d-flex flex-column gap-1">
                @foreach ($menu as [$label, $ikon, $url])
                    <a href="{{ $url }}"
                       class="{{ str_starts_with(url()->current(), $url) ? 'aktif' : '' }}">
                        <i class="bi bi-{{ $ikon }}"></i>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto pt-4 px-2 text-white">
                <div class="fw-semibold">
                    {{ auth()->user()->name }}
                </div>

                <div class="small opacity-75 mb-2">
                    {{ ucfirst(auth()->user()->role) }}
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-grow-1 p-3 p-lg-4" style="min-width: 0">

@else

    <nav class="atas">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="merek" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-upi.webp') }}" alt="Logo UPI">
                <span class="opacity-50">|</span>
                <i class="bi bi-trophy-fill"></i>
               Sistem Prestasi Ilmu Komputer
            </a>

            <a class="btn btn-light px-4" href="{{ route('login') }}">
                <i class="bi bi-person-fill"></i> Masuk
            </a>

        </div>
    </nav>

    <main class="container py-4">

@endauth

        @if (session('sukses'))
            <div class="alert alert-success">
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('gagal'))
            <div class="alert alert-danger">
                {{ session('gagal') }}
            </div>
        @endif

        @if ($errors->any() && ! request()->routeIs('login'))
            <div class="alert alert-danger">
                @foreach ($errors->all() as $pesan)
                    <div>{{ $pesan }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')

    </main>

@auth
    </div>
@endauth

</body>
</html>