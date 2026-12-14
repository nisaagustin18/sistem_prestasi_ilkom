<?php

namespace App\Http\Controllers;

use App\Models\BuktiPrestasi;
use App\Models\Kategori;
use App\Models\Prestasi;
use App\Models\Tingkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $data = $this->milikSaya()->with(['kategori', 'tingkat', 'bukti', 'verifikasi'])->latest()->get();

        return view('mahasiswa.prestasi.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new Prestasi);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $prestasi = $this->milikSaya()->create($data);
        $this->simpanBukti($request, $prestasi);

        return redirect()->route('mahasiswa.prestasi.index')->with('sukses', 'Prestasi berhasil diajukan.');
    }

    public function edit(int $id)
    {
        return $this->form($this->bisaDiubah($id));
    }

    public function update(Request $request, int $id)
    {
        $prestasi = $this->bisaDiubah($id);
        $data = $this->validasi($request, false);
        $data['status'] = 'menunggu'; // setelah diperbaiki, diperiksa lagi
        $prestasi->update($data);
        $this->simpanBukti($request, $prestasi);

        return redirect()->route('mahasiswa.prestasi.index')->with('sukses', 'Prestasi berhasil diubah.');
    }

    public function destroy(int $id)
    {
        $prestasi = $this->bisaDiubah($id);

        foreach ($prestasi->bukti as $bukti) {
            Storage::delete($bukti->path);
        }

        $prestasi->delete();

        return back()->with('sukses', 'Prestasi berhasil dihapus.');
    }

    public function lihatBukti(int $id)
    {
        $bukti = BuktiPrestasi::findOrFail($id);
        $user = auth()->user();

        // mahasiswa hanya boleh membuka buktinya sendiri
        if ($user->role === 'mahasiswa') {
            abort_unless($bukti->prestasi->mahasiswa->user_id === $user->id, 403);
        }

        return Storage::response($bukti->path, $bukti->nama_file);
    }

    public function hapusBukti(int $id)
    {
        $bukti = BuktiPrestasi::findOrFail($id);
        $prestasi = $this->bisaDiubah($bukti->prestasi_id);

        if ($prestasi->bukti()->count() <= 1) {
            return back()->with('gagal', 'Minimal harus ada satu bukti. Unggah yang baru dulu.');
        }

        Storage::delete($bukti->path);
        $bukti->delete();

        return back()->with('sukses', 'Bukti berhasil dihapus.');
    }

    // Semua prestasi milik mahasiswa yang sedang login
    private function milikSaya()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa belum lengkap.');

        return $mahasiswa->prestasi();
    }

    private function bisaDiubah(int $id): Prestasi
    {
        $prestasi = $this->milikSaya()->findOrFail($id);
        abort_if($prestasi->status === 'disetujui', 403, 'Prestasi yang sudah disetujui tidak bisa diubah.');

        return $prestasi;
    }

    private function form(Prestasi $prestasi)
    {
        return view('mahasiswa.prestasi.form', [
            'prestasi' => $prestasi,
            'kategori' => Kategori::orderBy('nama')->get(),
            'tingkat' => Tingkat::orderBy('id')->get(),
        ]);
    }

    private function validasi(Request $request, bool $baru): array
    {
        $data = $request->validate([
            'nama_prestasi' => ['required', 'string', 'max:255'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'tingkat_id' => ['required', 'exists:tingkat,id'],
            'tanggal_perolehan' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            // bukti wajib saat tambah, maksimal 2 MB
            'bukti' => [$baru ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        unset($data['bukti']); // file disimpan ke tabel bukti_prestasi

        return $data;
    }

    private function simpanBukti(Request $request, Prestasi $prestasi): void
    {
        if ($file = $request->file('bukti')) {
            $prestasi->bukti()->create([
                'nama_file' => $file->getClientOriginalName(),
                'path' => $file->store('bukti'), // tersimpan di storage/app/bukti (tidak publik)
            ]);
        }
    }
}