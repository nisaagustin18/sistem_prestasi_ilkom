@extends('layout')

@section('content')
    <form method="POST" action="{{ route('daftar') }}" class="card p-4 mx-auto" style="max-width: 480px">
        @csrf
        <h1 class="h4 mb-3">Daftar Akun Mahasiswa</h1>

        <label class="form-label">Nama lengkap</label>
        <input class="form-control mb-3" name="name" value="{{ old('name') }}" required>

        <label class="form-label">Email kampus</label>
        <input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" placeholder="nama@upi.edu" required>

        <label class="form-label">NIM</label>
        <input class="form-control mb-3" name="nim" value="{{ old('nim') }}" required>

        <label class="form-label">Angkatan</label>
        <input class="form-control mb-3" type="number" name="angkatan" value="{{ old('angkatan') }}" required>

        <label class="form-label">Program Studi</label>
        <select class="form-select mb-3" name="prodi" required>
            @foreach (['Ilmu Komputer', 'Pendidikan Ilmu Komputer'] as $prodi)
                <option @selected(old('prodi') === $prodi)>{{ $prodi }}</option>
            @endforeach
        </select>

        <label class="form-label">Password (minimal 8 karakter)</label>
        <input class="form-control mb-3" type="password" name="password" minlength="8" required>

        <label class="form-label">Ulangi password</label>
        <input class="form-control mb-4" type="password" name="password_confirmation" required>

        <button class="btn btn-primary">Daftar</button>
        <a class="btn btn-link" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
    </form>
@endsection