<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Satu controller untuk tiga halaman: admin, dosen, dan mahasiswa ($role dari alamat URL)
class PenggunaController extends Controller
{
    private const PRODI = ['Ilmu Komputer', 'Pendidikan Ilmu Komputer'];

    public function index(string $role)
    {
        $data = User::where('role', $role)->with(['mahasiswa', 'dosen'])->orderBy('name')->get();

        return view('admin.pengguna.index', compact('data', 'role'));
    }

    public function create(string $role)
    {
        return $this->form($role, new User);
    }

    public function edit(string $role, int $id)
    {
        return $this->form($role, $this->cari($role, $id));
    }

    public function store(Request $request, string $role)
    {
        $this->simpan($request, $role, new User);

        return redirect()->route('admin.pengguna.index', $role)->with('sukses', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, string $role, int $id)
    {
        $this->simpan($request, $role, $this->cari($role, $id));

        return redirect()->route('admin.pengguna.index', $role)->with('sukses', 'Data berhasil diubah.');
    }

    public function destroy(string $role, int $id)
    {
        $user = $this->cari($role, $id);

        if ($user->id === auth()->id()) {
            return back()->with('gagal', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($user->dosen && $user->dosen->verifikasi()->exists()) {
            return back()->with('gagal', 'Dosen ini sudah punya riwayat verifikasi.');
        }

        $user->delete(); // data mahasiswa/dosen dan prestasinya ikut terhapus

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    private function cari(string $role, int $id): User
    {
        return User::where('role', $role)->findOrFail($id);
    }

    private function form(string $role, User $user)
    {
        return view('admin.pengguna.form', [
            'role' => $role,
            'user' => $user,
            'profil' => $role === 'admin' ? null : $user->$role, // $user->mahasiswa atau $user->dosen
            'daftarProdi' => self::PRODI,
        ]);
    }

    private function simpan(Request $request, string $role, User $user): void
    {
        $profil = $role === 'admin' ? null : $user->$role;

        $aturan = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // password wajib saat tambah, boleh kosong saat ubah
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8'],
        ];

        if ($role === 'mahasiswa') {
            $aturan['nim'] = ['required', 'string', 'max:20', Rule::unique('mahasiswa')->ignore($profil?->id)];
            $aturan['angkatan'] = ['required', 'integer', 'between:2000,2100'];
        }

        if ($role === 'dosen') {
            $aturan['nip'] = ['required', 'string', 'max:30', Rule::unique('dosen')->ignore($profil?->id)];
        }

        if ($role !== 'admin') {
            $aturan['prodi'] = ['required', Rule::in(self::PRODI)];
        }

        $data = $request->validate($aturan);

        // transaction: kalau salah satu gagal disimpan, semuanya dibatalkan
        DB::transaction(function () use ($data, $role, $user) {
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role = $role;

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();

            if ($role !== 'admin') {
                $isi = array_diff_key($data, array_flip(['name', 'email', 'password']));
                $user->$role()->updateOrCreate([], $isi);
            }
        });
    }
}