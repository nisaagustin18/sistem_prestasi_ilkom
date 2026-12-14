@extends('layout')

@section('content')
    <div class="card p-4 mb-3">
        <h1 class="h4">{{ $prestasi->nama_prestasi }}</h1>
        <p class="mb-1">{{ $prestasi->nama_kegiatan }} ({{ $prestasi->tanggal_perolehan }})</p>
        <p class="mb-1">{{ $prestasi->mahasiswa->user->name }}, {{ $prestasi->mahasiswa->nim }}, {{ $prestasi->mahasiswa->prodi }}</p>
        <p class="mb-1">Kategori: {{ $prestasi->kategori->nama }} | Tingkat: {{ $prestasi->tingkat->nama }}</p>
        <p class="mb-2">{{ $prestasi->deskripsi }}</p>
        <p class="mb-1">Status: <strong>{{ ucfirst($prestasi->status) }}</strong></p>
        @forelse ($prestasi->bukti as $b)
            <a href="{{ route('bukti.lihat', $b->id) }}" target="_blank">{{ $b->nama_file }}</a>
        @empty
            <span class="text-muted">Tidak ada file bukti.</span>
        @endforelse
    </div>

    @if ($prestasi->status === 'menunggu')
        <form method="POST" action="{{ route('dosen.verifikasi.store', $prestasi->id) }}" class="card p-4 mb-3">
            @csrf
            <label class="form-label">Catatan (wajib jika perlu perbaikan)</label>
            <textarea class="form-control mb-3" name="catatan">{{ old('catatan') }}</textarea>
            <div class="d-flex gap-2">
                <button class="btn btn-success" name="status" value="disetujui">Setujui</button>
                <button class="btn btn-warning" name="status" value="perbaikan">Minta perbaikan</button>
            </div>
        </form>
    @endif

    <h2 class="h5">Riwayat pemeriksaan</h2>
    @forelse ($prestasi->verifikasi->sortByDesc('id') as $v)
        <div class="card p-3 mb-2">
            <p class="mb-1">{{ $v->tanggal_pemeriksaan }} oleh {{ $v->dosen->user->name }}: <strong>{{ ucfirst($v->status) }}</strong></p>
            <p class="mb-2">{{ $v->catatan }}</p>

            @if ($loop->first && $v->status === $prestasi->status && $v->dosen_id === auth()->user()->dosen?->id)
                <form method="POST" action="{{ route('dosen.verifikasi.update', $v->id) }}" class="input-group mb-2">
                    @csrf
                    @method('PUT')
                    <select class="form-select" name="status">
                        <option value="disetujui" @selected($v->status === 'disetujui')>Disetujui</option>
                        <option value="perbaikan" @selected($v->status === 'perbaikan')>Perbaikan</option>
                    </select>
                    <input class="form-control" name="catatan" value="{{ $v->catatan }}" placeholder="Catatan">
                    <button class="btn btn-outline-primary">Ubah</button>
                </form>
                <form method="POST" action="{{ route('dosen.verifikasi.destroy', $v->id) }}" onsubmit="return confirm('Batalkan verifikasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-muted">Belum pernah diperiksa.</p>
    @endforelse
@endsection