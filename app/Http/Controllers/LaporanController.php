<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Prestasi;
use App\Models\Tingkat;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman guest
    public function beranda(Request $request)
    {
        $data = $this->disetujui($request)->where('dipublikasikan', true)->get();

        return view('home', ['prestasi' => $data] + $this->pilihan());
    }

    // Rekapitulasi untuk admin dan dosen
    public function rekap(Request $request)
    {
        $data = $this->disetujui($request)->get();

        $rekap = [
            'Program Studi' => $data->countBy(fn ($p) => $p->mahasiswa->prodi),
            'Kategori' => $data->countBy(fn ($p) => $p->kategori->nama),
            'Tingkat' => $data->countBy(fn ($p) => $p->tingkat->nama),
        ];

        return view('laporan.rekap', compact('data', 'rekap') + $this->pilihan());
    }

    public function publikasi()
    {
        $data = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat'])
            ->where('status', 'disetujui')
            ->latest('tanggal_perolehan')
            ->get();

        return view('laporan.publikasi', compact('data'));
    }

    public function ubahPublikasi(int $id)
    {
        $prestasi = Prestasi::where('status', 'disetujui')->findOrFail($id);
        $prestasi->update(['dipublikasikan' => ! $prestasi->dipublikasikan]);

        return back()->with('sukses', 'Status publikasi diubah.');
    }

    private function disetujui(Request $request)
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'prodi' => ['nullable', 'string'],
            'kategori_id' => ['nullable', 'integer'],
            'tingkat_id' => ['nullable', 'integer'],
            'tahun' => ['nullable', 'integer'],
        ]);

        return Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat'])
            ->where('status', 'disetujui')
            ->saring($filter)
            ->latest('tanggal_perolehan');
    }

    private function pilihan(): array
    {
        return [
            'daftarKategori' => Kategori::orderBy('nama')->get(),
            'daftarTingkat' => Tingkat::orderBy('id')->get(),
        ];
    }
}