<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Verifikasi;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $data = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat'])
            ->where('status', $status)
            ->latest()
            ->get();

        return view('dosen.verifikasi.index', compact('data', 'status'));
    }

    public function show(int $id)
    {
        $prestasi = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'bukti', 'verifikasi.dosen.user'])
            ->findOrFail($id);

        return view('dosen.verifikasi.show', compact('prestasi'));
    }

    public function store(Request $request, int $id) // TAMBAH
    {
        $prestasi = Prestasi::findOrFail($id);
        abort_unless($prestasi->status === 'menunggu', 403, 'Prestasi ini sudah diperiksa.');
        abort_unless(auth()->user()->dosen, 403, 'Data dosen belum lengkap.');

        $data = $this->validasi($request);

        $prestasi->verifikasi()->create($data + [
            'dosen_id' => auth()->user()->dosen->id,
            'tanggal_pemeriksaan' => now()->toDateString(),
        ]);
        $prestasi->update(['status' => $data['status']]);

        return redirect()->route('dosen.verifikasi.index')->with('sukses', 'Verifikasi berhasil disimpan.');
    }

    public function update(Request $request, int $id) // UBAH
    {
        $verifikasi = $this->milikSayaDanTerakhir($id);
        $data = $this->validasi($request);

        $verifikasi->update($data);
        $verifikasi->prestasi->update(['status' => $data['status']] + $this->publikasi($data['status']));

        return back()->with('sukses', 'Verifikasi berhasil diubah.');
    }

    public function destroy(int $id) // HAPUS
    {
        $verifikasi = $this->milikSayaDanTerakhir($id);

        // hasil pemeriksaan dibatalkan, jadi prestasi menunggu lagi
        $verifikasi->prestasi->update(['status' => 'menunggu', 'dipublikasikan' => false]);
        $verifikasi->delete();

        return back()->with('sukses', 'Verifikasi dibatalkan.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'status' => ['required', 'in:disetujui,perbaikan'],
            'catatan' => ['nullable', 'required_if:status,perbaikan', 'string', 'max:1000'],
        ]);
    }

    // Hanya pemeriksaan terakhir, milik dosen ini, yang boleh diubah atau dihapus
    private function milikSayaDanTerakhir(int $id): Verifikasi
    {
        $verifikasi = Verifikasi::findOrFail($id);
        $prestasi = $verifikasi->prestasi;

        abort_unless(
            $verifikasi->dosen_id === auth()->user()->dosen?->id
            && $prestasi->verifikasi()->max('id') === $verifikasi->id
            && $prestasi->status === $verifikasi->status,
            403
        );

        return $verifikasi;
    }

    // Prestasi yang tidak disetujui tidak boleh tampil di halaman guest
    private function publikasi(string $status): array
    {
        return $status === 'disetujui' ? [] : ['dipublikasikan' => false];
    }
}