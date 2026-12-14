<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Prestasi;
use App\Models\Tingkat;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LaporanController extends Controller
{
    // Halaman guest
    public function beranda(Request $request)
    {
        $data = $this->disetujui($request)->where('dipublikasikan', true)->get();

        return view('home', ['prestasi' => $data] + $this->pilihan());
    }

    // API eksternal: gambar QR dibuat oleh api.qrserver.com
    public function qr(int $id)
    {
        $p = Prestasi::with('mahasiswa.user')
            ->where('status', 'disetujui')
            ->where('dipublikasikan', true)
            ->findOrFail($id);

        $teks = "TERVERIFIKASI\n{$p->mahasiswa->user->name}\n{$p->nama_prestasi}\n{$p->nama_kegiatan}";

        try {
            $respon = Http::timeout(10)->get('https://api.qrserver.com/v1/create-qr-code/', [
                'size' => '300x300',
                'margin' => 10,
                'data' => $teks,
            ]);
        } catch (ConnectionException $e) {
            abort(503, 'Layanan QR tidak bisa dihubungi. Cek koneksi internet.');
        }

        abort_unless($respon->successful(), 503, 'Layanan QR sedang bermasalah.');

        return response($respon->body())->header('Content-Type', 'image/png');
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