@extends('layout')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">Data {{ ucfirst($role) }}</h1>
        <a class="btn btn-primary" href="{{ route('admin.pengguna.create', $role) }}">Tambah</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped bg-white align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    @if ($role === 'mahasiswa') <th>NIM</th><th>Angkatan</th> @endif
                    @if ($role === 'dosen') <th>NIP</th> @endif
                    @if ($role !== 'admin') <th>Prodi</th> @endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        @if ($role === 'mahasiswa') <td>{{ $u->mahasiswa?->nim }}</td><td>{{ $u->mahasiswa?->angkatan }}</td> @endif
                        @if ($role === 'dosen') <td>{{ $u->dosen?->nip }}</td> @endif
                        @if ($role !== 'admin') <td>{{ $u->$role?->prodi }}</td> @endif
                        <td class="d-flex gap-2">
                            @if ($role === 'mahasiswa' && ! $u->aktif)
                                <form method="POST" action="{{ route('admin.akun.setujui', $u->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-success">Setujui</button>
                                </form>
                            @endif
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.pengguna.edit', [$role, $u->id]) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.pengguna.destroy', [$role, $u->id]) }}" onsubmit="return confirm('Hapus akun ini beserta datanya?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection 