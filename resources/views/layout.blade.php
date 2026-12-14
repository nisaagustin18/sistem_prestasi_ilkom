<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prestasi Mahasiswa Ilkom UPI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary d-print-none">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Prestasi Mahasiswa</a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Keluar</button>
                </form>
            @else
                <a class="btn btn-light btn-sm" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </nav>
    <main class="container py-4">
        @auth
            @php
                $menu = [
                    'admin' => [
                        'Admin' => route('admin.pengguna.index', 'admin'),
                        'Mahasiswa' => route('admin.pengguna.index', 'mahasiswa'),
                        'Dosen' => route('admin.pengguna.index', 'dosen'),
                        'Kategori' => route('admin.kategori.index'),
                        'Tingkat' => route('admin.tingkat.index'),
                        'Prestasi' => route('admin.prestasi.index'),
                        'Publikasi' => route('admin.publikasi.index'),
                        'Rekapitulasi' => route('rekap'),
                    ],
                    'dosen' => [
                        'Verifikasi Prestasi' => route('dosen.verifikasi.index'),
                        'Rekapitulasi' => route('rekap'),
                    ],
                    'mahasiswa' => [
                        'Prestasi Saya' => route('mahasiswa.prestasi.index'),
                    ],
                ][auth()->user()->role];
            @endphp
            <div class="d-flex flex-wrap gap-2 mb-3 d-print-none">
                @foreach ($menu as $label => $url)
                    <a class="btn btn-outline-primary btn-sm" href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        @endauth

        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif
        @if (session('gagal'))
            <div class="alert alert-danger">{{ session('gagal') }}</div>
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
</body>
</html>