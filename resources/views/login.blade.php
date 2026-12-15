
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &mdash; Prestasi Mahasiswa Ilkom UPI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">

    <style>
        :root {
            --merah: #A83250;
            --merah-tua: #76243D;
            --merah-muda: #D46B86;
            --blush: #F0CED8;
            --latar: #FFF7F9;
            --teks: #49343C;
        }

        /* BACKGROUND GEDUNG FPMIPA UPI */
        body.login-page {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;

            background-image:
                linear-gradient(
                    120deg,
                    rgba(255, 240, 245, 0.65),
                    rgba(248, 218, 228, 0.65)
                ),
                url('/images/fpmipa-upi.jpg') !important;

            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 485px;
            background: white !important;
            border: 1px solid #F0DDE2 !important;
            border-radius: 22px !important;
            box-shadow: 0 15px 40px rgba(118, 36, 61, .15) !important;
            overflow: hidden;
        }

        .login-top {
            background: linear-gradient(120deg, #76243D, #A83250) !important;
            border-bottom: 4px solid #F0CED8 !important;
            color: white !important;
            text-align: center;
            padding: 32px 25px 25px;
        }

        .login-top h1 {
            color: white !important;
            font-size: 20px;
            font-weight: 800;
            margin: 15px 0 5px;
        }

        .login-top p {
            color: #F9E8ED !important;
            font-size: 14px;
            margin-bottom: 0;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: #F0CED8 !important;
            color: #76243D !important;
            border: 1px solid rgba(255,255,255,.4);
        }

        .brand-badge svg {
            width: 28px;
            height: 28px;
        }

        .login-body {
            background: white !important;
            padding: 30px 36px;
        }

        .login-body .form-label {
            color: #49343C !important;
            font-weight: 600;
            font-size: 14px;
        }

        .login-body .form-control {
            background: #FFF7F9 !important;
            border: 1px solid #EBD5DC !important;
            color: #49343C !important;
            border-radius: 10px;
            min-height: 46px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-body .form-control:focus {
            background: white !important;
            border-color: #D46B86 !important;
            box-shadow: 0 0 0 .2rem rgba(212, 107, 134, .15) !important;
        }

        .login-body .ico {
            color: #A83250 !important;
        }

        .login-body .ico svg,
        .eye-btn svg {
            width: 19px;
            height: 19px;
        }

        .eye-btn {
            color: #A83250 !important;
        }

        .eye-btn:hover {
            color: #76243D !important;
        }

        .btn-login {
            width: 100%;
            min-height: 48px;
            background: linear-gradient(110deg, #A83250, #76243D) !important;
            border: none !important;
            color: white !important;
            border-radius: 11px !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login svg {
            width: 18px;
            height: 18px;
            vertical-align: middle;
            margin-left: 5px;
        }

        .btn-login:hover {
            background: #76243D !important;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(118, 36, 61, .2);
        }

        .login-foot {
            color: #8C747D !important;
            text-align: center;
            font-size: 12px;
            margin-top: 25px;
            margin-bottom: 0;
        }

        .login-page a {
            color: #A83250 !important;
            font-weight: 600;
            text-decoration: none;
        }

        .login-page a:hover {
            color: #76243D !important;
            text-decoration: underline;
        }

        .login-body .alert-danger {
            background: #FFF0F3;
            color: #A83250;
            border: 1px solid #F0CED8;
        }

        .login-register {
            text-align: center;
            margin-top: 12px;
            margin-bottom: 0;
        }

        @media (max-width: 576px) {
            body.login-page {
                padding: 25px 15px;
                background-position: center;
            }

            .login-body {
                padding: 25px 22px;
            }

            .login-top h1 {
                font-size: 17px;
            }

            .login-top p {
                font-size: 12px;
            }
        }
    </style>
</head>

<body class="login-page">

    @php
        $svgIkon = fn (string $paths) =>
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</svg>';
    @endphp

    <div class="login-card">
        <div class="login-top">
            <span class="brand-badge">
                {!! $svgIkon('<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12.5V17c0 1.66 2.69 3 6 3s6-1.34 6-3v-4.5"/>') !!}
            </span>

            <h1>Sistem Informasi Prestasi Mahasiswa</h1>
            <p>Ilmu Komputer &bull; Universitas Pendidikan Indonesia</p>
        </div>

        <div class="login-body">

            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label class="form-label" for="email">Email</label>

                <div class="input-ico mb-3">
                    <span class="ico">
                        {!! $svgIkon('<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>') !!}
                    </span>

                    <input class="form-control" type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@student.upi.edu" required autofocus>
                </div>

                <label class="form-label" for="password">Password</label>

                <div class="input-ico pw mb-4">
                    <span class="ico">
                        {!! $svgIkon('<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>') !!}
                    </span>

                    <input class="form-control" type="password" id="password" name="password"
                        placeholder="Masukkan password" required>

                    <button type="button" class="eye-btn" id="togglePw" aria-label="Lihat password">
                        <span id="eyeOn">
                            {!! $svgIkon('<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>') !!}
                        </span>

                        <span id="eyeOff" style="display:none">
                            {!! $svgIkon('<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>') !!}
                        </span>
                    </button>
                </div>

                <button type="submit" class="btn-login">
                    Masuk
                    {!! $svgIkon('<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>') !!}
                </button>
            </form>

            <p class="login-foot">
                &copy; {{ date('Y') }} Ilmu Komputer &mdash; Universitas Pendidikan Indonesia
            </p>
        </div>
    </div>

    @if (session('sukses'))
        <p style="text-align:center; color:#A83250; margin-top:10px;">
            {{ session('sukses') }}
        </p>
    @endif

    <p class="login-register">
        <a href="{{ route('daftar') }}">Belum punya akun? Daftar</a>
    </p>

    <script>
        var pw = document.getElementById('password');
        var btn = document.getElementById('togglePw');
        var eyeOn = document.getElementById('eyeOn');
        var eyeOff = document.getElementById('eyeOff');

        btn.addEventListener('click', function () {
            var tampil = pw.type === 'password';
            pw.type = tampil ? 'text' : 'password';
            eyeOn.style.display = tampil ? 'none' : '';
            eyeOff.style.display = tampil ? '' : 'none';
        });
    </script>

</body>
</html>
