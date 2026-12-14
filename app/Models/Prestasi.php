<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    protected $guarded = ['id'];

    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function tingkat() { return $this->belongsTo(Tingkat::class); }
    public function bukti() { return $this->hasMany(BuktiPrestasi::class); }
    public function verifikasi() { return $this->hasMany(Verifikasi::class); }

    // Pencarian dan penyaringan, dipakai dengan Prestasi::saring($filter)
    public function scopeSaring($query, array $f)
    {
        return $query
            ->when($f['cari'] ?? null, fn ($q, $v) => $q->whereHas('mahasiswa.user', fn ($u) => $u->where('name', 'like', "%$v%")))
            ->when($f['prodi'] ?? null, fn ($q, $v) => $q->whereHas('mahasiswa', fn ($m) => $m->where('prodi', $v)))
            ->when($f['kategori_id'] ?? null, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when($f['tingkat_id'] ?? null, fn ($q, $v) => $q->where('tingkat_id', $v))
            ->when($f['tahun'] ?? null, fn ($q, $v) => $q->whereYear('tanggal_perolehan', $v));
    }
}