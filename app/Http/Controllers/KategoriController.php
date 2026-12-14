<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // TingkatController memakai ulang semua fungsi di sini, cukup mengganti tiga nilai ini
    protected string $model = Kategori::class;
    protected string $nama = 'Kategori';
    protected string $rute = 'admin.kategori';

    public function index() // LIHAT
    {
        return view('admin.referensi', [
            'data' => $this->model::withCount('prestasi')->orderBy('nama')->get(),
            'judul' => $this->nama,
            'rute' => $this->rute,
        ]);
    }

    public function store(Request $request) // TAMBAH
    {
        $this->model::create($this->validasi($request));

        return back()->with('sukses', "$this->nama berhasil ditambahkan.");
    }

    public function update(Request $request, int $id) // UBAH
    {
        $this->model::findOrFail($id)->update($this->validasi($request, $id));

        return back()->with('sukses', "$this->nama berhasil diubah.");
    }

    public function destroy(int $id) // HAPUS
    {
        $item = $this->model::findOrFail($id);

        if ($item->prestasi()->exists()) {
            return back()->with('gagal', "$this->nama ini masih dipakai pada data prestasi.");
        }

        $item->delete();

        return back()->with('sukses', "$this->nama berhasil dihapus.");
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $tabel = (new $this->model)->getTable();

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', "unique:$tabel,nama".($id ? ",$id" : '')],
        ]);
    }
}