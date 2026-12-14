<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\Prestasi;
use App\Models\Tingkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPrestasiController extends Controller
{
    public function index()
    {
        $data = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'bukti'])->latest()->get();

        return view('admin.prestasi.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new Prestasi);
    }

    public function store(Request $request)
    {
        $prestasi = Prestasi::create($this->validasi($request, true));
        $this->simpanBukti($request, $prestasi);

        return redirect()->route('admin.prestasi.index')->with('sukses', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form(Prestasi::findOrFail($id));
    }

    public function update(Request $request, int $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        // data berubah, jadi harus diverifikasi lagi oleh dosen
        $prestasi->update($this->validasi($request, false) + ['status' => 'menunggu', 'dipublikasikan' => false]);
        $this->simpanBukti($request, $prestasi);

        return redirect()->route('admin.prestasi.index')->with('sukses', 'Prestasi berhasil diubah.');
    }

    public function destroy(int $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        foreach ($prestasi->bukti as $bukti) {
            Storage::delete($bukti->path);
        }

        $prestasi->delete();

        return back()->with('sukses', 'Prestasi berhasil dihapus.');
    }

    private function form(Prestasi $prestasi)
    {
        return view('admin.prestasi.form', [
            'prestasi' => $prestasi,
            'mahasiswa' => Mahasiswa::with('user')->orderBy('nim')->get(),
            'kategori' => Kategori::orderBy('nama')->get(),
            'tingkat' => Tingkat::orderBy('id')->get(),
        ]);
    }

    private function validasi(Request $request, bool $baru): array
    {
        $data = $request->validate([
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'nama_prestasi' => ['required', 'string', 'max:255'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'tingkat_id' => ['required', 'exists:tingkat,id'],
            'tanggal_perolehan' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'bukti' => [$baru ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        unset($data['bukti']);

        return $data;
    }

    private function simpanBukti(Request $request, Prestasi $prestasi): void
    {
        if ($file = $request->file('bukti')) {
            $prestasi->bukti()->create([
                'nama_file' => $file->getClientOriginalName(),
                'path' => $file->store('bukti'),
            ]);
        }
    }
}