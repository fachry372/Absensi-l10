<?php

namespace App\Http\Controllers\Kelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $kelasId = $user->id;
        $kelas = $user->kelas;
        $jurusanId = $user->jurusan_id;

        // 🔍 Jumlah guru dengan jurusan yang sama
        $jumlahGuruTki = Guru::where('jurusan_id', $jurusanId)->count();

        // 📅 Hari ini
        $today = Carbon::today()->toDateString();

        // 🔎 Ambil absensi tidak hadir hari ini (izin, sakit, alfa) hanya untuk guru dengan jurusan yang sama
        $absensiHariIni = Absensi::with('guru')
            ->where('kelas_id', $kelasId)
            ->whereDate('tanggal', $today)
            ->whereIn('keterangan', ['izin', 'sakit', 'alfa'])
            ->whereHas('guru', function ($query) use ($jurusanId) {
                $query->where('jurusan_id', $jurusanId);
            })
            ->get();

        $jumlahTidakHadir = $absensiHariIni->count();

        return view('kelas.dashboard', compact(
            'kelas',
            'jumlahGuruTki',
            'jumlahTidakHadir',
            'absensiHariIni'
        ));
    }
}
