@extends('layout')

@section('content')
    <form method="POST" class="card p-4 mx-auto" style="max-width: 520px"
          action="{{ $user->exists ? route('admin.pengguna.update', [$role, $user->id]) : route('admin.pengguna.store', $role) }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <h1 class="h4 mb-3">{{ $user->exists ? 'Ubah' : 'Tambah' }} {{ ucfirst($role) }}</h1>

        <label class="form-label">Nama</label>
        <input class="form-control mb-3" name="name" value="{{ old('name', $user->name) }}" required>

        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '(minimal 8 karakter)' }}</label>
        <input class="form-control mb-3" type="password" name="password" @required(! $user->exists)>

        @if ($role === 'mahasiswa')
            <label class="form-label">NIM</label>
            <input class="form-control mb-3" name="nim" value="{{ old('nim', $profil?->nim) }}" required>

            <label class="form-label">Angkatan</label>
            <input class="form-control mb-3" type="number" name="angkatan" value="{{ old('angkatan', $profil?->angkatan) }}" required>
        @endif

        @if ($role === 'dosen')
            <label class="form-label">NIP</label>
            <input class="form-control mb-3" name="nip" value="{{ old('nip', $profil?->nip) }}" required>
        @endif

        @if ($role !== 'admin')
            <label class="form-label">Program Studi</label>
            <select class="form-select mb-3" name="prodi" required>
                @foreach ($daftarProdi as $prodi)
                    <option @selected(old('prodi', $profil?->prodi) === $prodi)>{{ $prodi }}</option>
                @endforeach
            </select>
        @endif

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a class="btn btn-light" href="{{ route('admin.pengguna.index', $role) }}">Batal</a>
        </div>
    </form>
@endsection