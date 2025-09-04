<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $jurusanId = $request->input('jurusan_id');

    $query = User::query();

    // Jika pengawas memiliki jurusan → filter user hanya dari jurusan tsb
    if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id) {
        $query->where('jurusan_id', auth()->user()->jurusan_id);
    } elseif ($jurusanId) {
        $query->where('jurusan_id', $jurusanId);
    }

    if ($search) {
        $query->where('name', 'like', '%' . $search . '%');
    }

    $users = $query->orderBy('name')->paginate(10)->withQueryString();

    // Jurusan list untuk dropdown
    $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
        ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
        : Jurusan::orderBy('nama')->get();

    return view('pengawas.users.index', compact('users', 'search', 'jurusanList', 'jurusanId'));
}




public function create()
{
    $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
        ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
        : Jurusan::orderBy('nama')->get();

    return view('pengawas.users.create', compact('jurusanList'));
}



public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'role' => 'required|in:kelas,pengawas',
        'password' => 'required|min:6|confirmed',
        'jurusan_id' => 'nullable|exists:jurusans,id',
    ]);

    $jurusanId = $request->jurusan_id;

    // Jika pengawas punya jurusan → kunci ke jurusannya
    if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id) {
        $jurusanId = auth()->user()->jurusan_id;
    }

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'kelas' => $request->role === 'kelas' ? $request->name : null,
        'jurusan_id' => $jurusanId,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('pengawas.users.index')->with('success', 'User berhasil ditambahkan.');
}


public function edit(User $user)
{
    $jurusanList = (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
        ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
        : Jurusan::orderBy('nama')->get();

    return view('pengawas.users.edit', compact('user', 'jurusanList'));
}

public function update(Request $request, User $user)
{
    // Validasi dasar
    $rules = [
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'jurusan_id' => 'nullable|exists:jurusans,id',
    ];

    // Validasi role hanya jika user yang diedit punya jurusan
    if ($user->jurusan_id !== null) {
        $rules['role'] = 'required|in:kelas,pengawas';
    }

    $request->validate($rules);

    $jurusanId = $request->jurusan_id;

    // Kunci jurusan jika pengawas login punya jurusan
    if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id) {
        $jurusanId = auth()->user()->jurusan_id;
    }

    // Update data user
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $user->jurusan_id !== null ? $request->role : $user->role, // Hanya update role jika punya jurusan
        'kelas' => ($request->role === 'kelas') ? $request->name : null,
        'jurusan_id' => $jurusanId,
    ]);

    // Update password jika diisi
    if ($request->filled('password')) {
        $request->validate([
            'password' => 'min:6|confirmed'
        ]);
        $user->update([
            'password' => Hash::make($request->password)
        ]);
    }

    return redirect()->route('pengawas.users.index')
        ->with('success', 'User berhasil diperbarui.');
}


    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            auth()->logout();
            $user->delete();
            return redirect()->route('login')->with('success', 'Akun Anda telah dihapus dan Anda telah logout otomatis.');
        }

        $user->delete();

        return redirect()->route('pengawas.users.index')->with('success', 'User berhasil dihapus.');
    }
}
