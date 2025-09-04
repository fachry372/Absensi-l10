<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Jurusan;   // Import model Jurusan
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $auth = auth()->user();
        $isPengawasJurusan = $auth->role === 'pengawas' && $auth->jurusan_id;

        // Hitung jumlah guru berdasarkan jurusan (jika pengawas punya jurusan)
        $jumlahGuru = Guru::when($isPengawasJurusan, function ($query) use ($auth) {
            $query->where('jurusan_id', $auth->jurusan_id);
        })->count();

        // Hitung jumlah kelas berdasarkan jurusan (jika pengawas punya jurusan)
        $jumlahKelas = User::where('role', 'kelas')
            ->when($isPengawasJurusan, function ($query) use ($auth) {
                $query->where('jurusan_id', $auth->jurusan_id);
            })->count();

        // Hitung jumlah total absensi berdasarkan jurusan guru (jika pengawas punya jurusan)
        $totalAbsensi = Absensi::when($isPengawasJurusan, function ($query) use ($auth) {
            $query->whereHas('guru', function ($q) use ($auth) {
                $q->where('jurusan_id', $auth->jurusan_id);
            });
        })->count();

        // Ambil absensi tidak hadir hari ini berdasarkan jurusan guru (jika pengawas punya jurusan)
        $tanggalHariIni = Carbon::today()->toDateString();

        $tidakHadirHariIni = Absensi::whereDate('tanggal', $tanggalHariIni)
            ->whereIn('keterangan', ['izin', 'sakit', 'alfa'])
            ->when($isPengawasJurusan, function ($query) use ($auth) {
                $query->whereHas('guru', function ($q) use ($auth) {
                    $q->where('jurusan_id', $auth->jurusan_id);
                });
            })
            ->with('guru', 'kelas')
            ->get();

        $jumlahTidakHadirHariIni = $tidakHadirHariIni->count();

        // Hitung jumlah jurusan jika pengawas tanpa jurusan (akses penuh)
        $jumlahJurusan = null;
        if ($auth->role === 'pengawas' && is_null($auth->jurusan_id)) {
            $jumlahJurusan = Jurusan::count();
        }

        return view('pengawas.dashboard', compact(
            'jumlahGuru',
            'jumlahKelas',
            'totalAbsensi',
            'jumlahTidakHadirHariIni',
            'tidakHadirHariIni',
            'jumlahJurusan'  // Kirim juga ke view
        ));
    }
}
