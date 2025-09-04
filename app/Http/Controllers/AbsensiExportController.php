<?php

namespace App\Http\Controllers;

use App\Exports\AbsensiGuruExport;
use App\Exports\AbsensiSemuaGuruExport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiExportController extends Controller
{
    public function export(Request $request, $kelasId)
    {
        $kelas = User::findOrFail($kelasId);

        return Excel::download(
            new AbsensiGuruExport(
                $kelasId,
                $kelas->name,
                $request->query('tanggal_dari'),
                $request->query('tanggal_sampai'),
                $request->query('nama_guru')
            ),
            'Absensi_' . $kelas->name . '.xlsx'
        );
    }

    public function exportAll(Request $request)
    {
        $user = auth()->user();

        // Cek apakah user pengawas punya jurusan
        $jurusanId = $user->jurusan_id ?? $request->query('jurusan_id'); // ambil dari auth jika ada, kalau tidak pakai dari request
        $jurusanNama = $user->jurusan->nama ?? \App\Models\Jurusan::find($jurusanId)?->nama ?? 'SemuaJurusan';

        $bulan = $request->bulan;
        $tanggalDari = $bulan . '-01';
        $tanggalSampai = date("Y-m-t", strtotime($tanggalDari));

        return Excel::download(
            new AbsensiSemuaGuruExport(
                $tanggalDari,
                $tanggalSampai,
                null,
                $jurusanId,
                $bulan
            ),
            'Absensi_' . $jurusanNama . '_' . $bulan . '.xlsx'
        );
    }
}
