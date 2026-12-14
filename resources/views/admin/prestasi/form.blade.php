@extends('layout')

@section('content')
    <div class="card p-4 mx-auto" style="max-width: 600px">
        <h1 class="h4 mb-3">{{ $prestasi->exists ? 'Ubah' : 'Tambah' }} Prestasi</h1>

        <form method="POST" enctype="multipart/form-data"
              action="{{ $prestasi->exists ? route('admin.prestasi.update', $prestasi->id) : route('admin.prestasi.store') }}">
            @csrf
            @if ($prestasi->exists) @method('PUT') @endif

            <label class="form-label">Mahasiswa</label>
            <select class="form-select mb-3" name="mahasiswa_id" required>
                @foreach ($mahasiswa as $m)
                    <option value="{{ $m->id }}" @selected(old('mahasiswa_id', $prestasi->mahasiswa_id) == $m->id)>{{ $m->nim }} - {{ $m->user->name }}</option>
                @endforeach
            </select>

            <label class="form-label">Nama prestasi</label>
            <input class="form-control mb-3" name="nama_prestasi" value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}" placeholder="Contoh: Juara 1" required>

            <label class="form-label">Nama kegiatan</label>
            <input class="form-control mb-3" name="nama_kegiatan" value="{{ old('nama_kegiatan', $prestasi->nama_kegiatan) }}" required>

            <label class="form-label">Kategori</label>
            <select class="form-select mb-3" name="kategori_id" required>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id', $prestasi->kategori_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>

            <label class="form-label">Tingkat</label>
            <select class="form-select mb-3" name="tingkat_id" required>
                @foreach ($tingkat as $t)
                    <option value="{{ $t->id }}" @selected(old('tingkat_id', $prestasi->tingkat_id) == $t->id)>{{ $t->nama }}</option>
                @endforeach
            </select>

            <label class="form-label">Tanggal perolehan</label>
            <input class="form-control mb-3" type="date" name="tanggal_perolehan" value="{{ old('tanggal_perolehan', $prestasi->tanggal_perolehan) }}" required>

            <label class="form-label">Deskripsi (opsional)</label>
            <textarea class="form-control mb-3" name="deskripsi" rows="3">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>

            <label class="form-label">{{ $prestasi->exists ? 'Tambah bukti (opsional)' : 'Bukti / sertifikat' }} (PDF/JPG/PNG, maks. 2 MB)</label>
            <input class="form-control mb-3" type="file" name="bukti" accept=".pdf,.jpg,.jpeg,.png" @required(! $prestasi->exists)>

            <button class="btn btn-primary">Simpan</button>
            <a class="btn btn-light" href="{{ route('admin.prestasi.index') }}">Batal</a>
        </form>
    </div>
@endsection