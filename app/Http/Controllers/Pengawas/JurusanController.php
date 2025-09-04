<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    /**
     * Menampilkan daftar semua jurusan
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Jurusan::query();

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $jurusan = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('pengawas.jurusan.index', compact('jurusan', 'search'));
    }


    /**
     * Menampilkan form tambah jurusan
     */
    public function create()
    {
        return view('pengawas.jurusan.create');
    }

    /**
     * Simpan jurusan baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:jurusans,nama',
        ]);

        Jurusan::create([
            'nama' => $request->nama,
        ]);

        return redirect()->route('pengawas.jurusan.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jurusan
     */
    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('pengawas.jurusan.edit', compact('jurusan'));
    }

    /**
     * Update data jurusan
     */
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:jurusans,nama,' . $jurusan->id,
        ]);

        $jurusan->update([
            'nama' => $request->nama,
        ]);

        return redirect()->route('pengawas.jurusan.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    /**
     * Hapus jurusan
     */
    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        // Cek apakah jurusan ini dipakai di tabel guru
        $countGurus = $jurusan->gurus()->count();

        // Cek apakah jurusan ini dipakai di tabel user
        $countUsers = $jurusan->users()->count();

        if ($countGurus > 0 || $countUsers > 0) {
            $msg = "Jurusan tidak bisa dihapus karena masih digunakan oleh ";

            if ($countGurus > 0) {
                $msg .= "{$countGurus} guru";
            }

            if ($countGurus > 0 && $countUsers > 0) {
                $msg .= " dan ";
            }

            if ($countUsers > 0) {
                $msg .= "{$countUsers} user";
            }

            $msg .= ".";

            return redirect()->route('pengawas.jurusan.index')->with('error', $msg);
        }

        // Jika aman, hapus
        $jurusan->delete();

        return redirect()->route('pengawas.jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }

}
