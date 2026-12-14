<form method="GET" class="row g-2 mb-3 d-print-none">
    <div class="col-md-3">
        <input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Nama mahasiswa">
    </div>
    <div class="col-md-2">
        <select class="form-select" name="prodi">
            <option value="">Semua prodi</option>
            @foreach (['Ilmu Komputer', 'Pendidikan Ilmu Komputer'] as $prodi)
                <option @selected(request('prodi') === $prodi)>{{ $prodi }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="kategori_id">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $k)
                <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="tingkat_id">
            <option value="">Semua tingkat</option>
            @foreach ($daftarTingkat as $t)
                <option value="{{ $t->id }}" @selected(request('tingkat_id') == $t->id)>{{ $t->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input class="form-control" type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun">
    </div>
    <div class="col-md-1">
        <button class="btn btn-primary w-100">Cari</button>
    </div>
</form>