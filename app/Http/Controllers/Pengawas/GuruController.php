<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Models\Jurusan;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('jurusan');

        // Jika pengawas memiliki jurusan, filter otomatis
        if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null) {
            $query->where('jurusan_id', auth()->user()->jurusan_id);
        } elseif ($request->filled('jurusan')) {
            $query->where('jurusan_id', $request->jurusan);
        }

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $guru = $query->orderBy('nama')->paginate(10)->withQueryString();

        // Jurusan list: semua jika pengawas tidak punya jurusan, kalau punya hanya satu
        $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null)
            ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
            : Jurusan::orderBy('nama')->get();

        return view('pengawas.guru.index', compact('guru', 'jurusanList'));
    }

    public function create()
    {
        $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null)
            ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
            : Jurusan::orderBy('nama')->get();

        return view('pengawas.guru.create', compact('jurusanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'no_hp' => 'nullable|string|min:10|max:15',
        ]);

        $data = $request->all();

        if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null) {
            $data['jurusan_id'] = auth()->user()->jurusan_id;
        }

        Guru::create($data);

        return redirect()->route('pengawas.guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit(Guru $guru)
    {
        // Batasi akses jika pengawas punya jurusan dan guru bukan dari jurusannya
        if (auth()->user()->role === 'pengawas' &&
            auth()->user()->jurusan_id !== null &&
            $guru->jurusan_id !== auth()->user()->jurusan_id) {
            abort(403, 'Tidak diizinkan mengedit data guru dari jurusan lain.');
        }

        $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null)
            ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
            : Jurusan::orderBy('nama')->get();

        return view('pengawas.guru.edit', compact('guru', 'jurusanList'));
    }

    public function update(Request $request, Guru $guru)
    {
        if (auth()->user()->role === 'pengawas' &&
            auth()->user()->jurusan_id !== null &&
            $guru->jurusan_id !== auth()->user()->jurusan_id) {
            abort(403, 'Tidak diizinkan mengedit data guru dari jurusan lain.');
        }

        $request->validate([
            'nama' => 'required',
            'jurusan_id' => 'nullable|exists:jurusans,id',
            'no_hp' => 'nullable|string|min:10|max:15',
        ]);

        $data = $request->all();

        if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id !== null) {
            $data['jurusan_id'] = auth()->user()->jurusan_id;
        }

        $guru->update($data);

        return redirect()->route('pengawas.guru.index')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        // Batasi hapus jika bukan dari jurusannya
        if (auth()->user()->role === 'pengawas' &&
            auth()->user()->jurusan_id !== null &&
            $guru->jurusan_id !== auth()->user()->jurusan_id) {
            abort(403, 'Tidak diizinkan menghapus data guru dari jurusan lain.');
        }

        if ($guru->absensis()->exists()) {
            return redirect()->route('pengawas.guru.index')
                ->with('error', 'Guru tidak dapat dihapus karena masih memiliki data absensi.');
        }

        $guru->delete();

        return redirect()->route('pengawas.guru.index')
            ->with('success', 'Data guru berhasil dihapus');
    }
}
