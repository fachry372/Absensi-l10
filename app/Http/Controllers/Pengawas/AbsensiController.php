<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Absensi;
use App\Models\User;
use App\Models\JumlahPertemuan;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jurusanId = $request->input('jurusan_id');
        $user = auth()->user();

        // Jika PENGAWAS tidak punya jurusan dan belum pilih jurusan → tampilkan daftar jurusan (dengan filter search jika ada)
        if ($user->role === 'pengawas' && is_null($user->jurusan_id) && !$jurusanId) {
            $jurusanList = Jurusan::query();

            if ($search) {
                $jurusanList->where('nama', 'like', '%' . $search . '%');
            }

            $jurusanList = $jurusanList->orderBy('nama')->get();

            return view('pengawas.absensi.index', [
                'jurusanList' => $jurusanList,
                'jurusanId' => null,
                'jurusan' => null,
                'kelas' => collect(),
                'search' => $search,
            ]);
        }

        // Mulai query kelas
        $query = User::where('role', 'kelas');
        $jurusan = null;

        if ($user->jurusan_id) {
            $query->where('jurusan_id', $user->jurusan_id);
            $jurusan = Jurusan::find($user->jurusan_id);
        } elseif ($jurusanId) {
            $query->where('jurusan_id', $jurusanId);
            $jurusan = Jurusan::find($jurusanId);
        }


        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $kelas = $query->orderBy('name')->get();

        // List jurusan tetap diperlukan untuk dropdown, jika pengawas tidak punya jurusan
        $jurusanList = $user->jurusan_id
            ? Jurusan::where('id', $user->jurusan_id)->get()
            : Jurusan::orderBy('nama')->get();

        return view('pengawas.absensi.index', [
            'kelas' => $kelas,
            'search' => $search,
            'jurusanList' => $jurusanList,
            'jurusanId' => $jurusanId,
            'jurusan' => $jurusan
        ]);
    }



    public function show(Request $request, $kelas)
{
    $kelasUser = User::where('id', $kelas)->where('role', 'kelas')->firstOrFail();

    $namaGuru = $request->query('nama_guru');
    $tanggalDari = $request->query('tanggal_dari');
    $tanggalSampai = $request->query('tanggal_sampai');

    $absensiGuruIds = Absensi::where('kelas_id', $kelas)
        ->when($tanggalDari, fn($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
        ->when($tanggalSampai, fn($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
        ->pluck('guru_id')->unique()->toArray();

    $queryGuru = Guru::query();

    if (auth()->user()->jurusan_id) {
        $queryGuru->where('jurusan_id', auth()->user()->jurusan_id);
    }

    if ($namaGuru) {
        $queryGuru->where(function ($query) use ($namaGuru) {
            $query->where('nama', 'like', "{$namaGuru}%")
                  ->orWhere('nama', 'like', "%{$namaGuru}%");
        })->orderByRaw("CASE WHEN nama LIKE ? THEN 0 ELSE 1 END", ["{$namaGuru}%"]);
    }

    if ($tanggalDari || $tanggalSampai) {
        $queryGuru->whereIn('id', $absensiGuruIds);
    }

    $paginatedGuru = $queryGuru->orderBy('nama')->paginate(10)->withQueryString();
    $guruIds = $paginatedGuru->pluck('id')->toArray();

    $absensiData = Absensi::where('kelas_id', $kelas)
        ->whereIn('guru_id', $guruIds)
        ->when($tanggalDari, fn($q) => $q->whereDate('tanggal', '>=', $tanggalDari))
        ->when($tanggalSampai, fn($q) => $q->whereDate('tanggal', '<=', $tanggalSampai))
        ->orderBy('tanggal')->get();

    $groupedAbsensi = $absensiData->groupBy('guru_id');

    $jumlahPerGuru = JumlahPertemuan::whereIn('guru_id', $guruIds)
        ->get()->keyBy('guru_id');

    // Ambil data jurusan untuk tombol kembali ke pilih kelas
    $jurusan = null;
    if ($kelasUser->jurusan_id) {
        $jurusan = Jurusan::find($kelasUser->jurusan_id);
    }

    return view('pengawas.absensi.show', [
        'kelasUser' => $kelasUser,
        'paginatedGuru' => $paginatedGuru,
        'semuaGuru' => $paginatedGuru,
        'groupedAbsensi' => $groupedAbsensi,
        'jumlahPerGuru' => $jumlahPerGuru,
        'jurusan' => $jurusan,  // <-- variabel jurusan dikirim ke view
    ]);
}

    public function formInputPerGuru($guruId, Request $request)
    {
        if (Auth::user()->role !== 'pengawas') {
            abort(403);
        }

        $guru = Guru::findOrFail($guruId);

        if (auth()->user()->jurusan_id && $guru->jurusan_id != auth()->user()->jurusan_id) {
            abort(403);
        }

        $latestAbsensi = Absensi::where('guru_id', $guruId)->latest('tanggal')->first();
        $jumlahPertemuan = JumlahPertemuan::where('guru_id', $guruId)->first();
        $redirectTo = $request->query('redirect_to');

        return view('pengawas.absensi.input_per_guru', compact('guru', 'latestAbsensi', 'jumlahPertemuan', 'redirectTo'));
    }

    public function storeJumlah(Request $request, $guruId)
    {
        if (Auth::user()->role !== 'pengawas') {
            abort(403);
        }

        $guru = Guru::findOrFail($guruId);

        if (auth()->user()->jurusan_id && $guru->jurusan_id != auth()->user()->jurusan_id) {
            abort(403);
        }

        $request->validate([
            'jml_minggu' => 'required|integer|min:1',
            'jml_pertemuan_per_minggu' => 'required|integer|min:1',
        ]);

        JumlahPertemuan::updateOrCreate(
            ['guru_id' => $guruId],
            [
                'jml_minggu' => $request->jml_minggu,
                'jml_pertemuan_per_minggu' => $request->jml_pertemuan_per_minggu,
            ]
        );

        $redirectTo = $request->input('redirect_to');

        return $redirectTo === 'showAll'
            ? redirect()->route('pengawas.absensi.semua')->with('success', 'Data berhasil disimpan.')
            : redirect()->route('pengawas.absensi.show', $redirectTo)->with('success', 'Data berhasil disimpan.');
    }

    public function showAll(Request $request)
    {
        $namaGuru = $request->query('nama_guru');
        $jurusanId = $request->query('jurusan_id');
        $tanggalDari = $request->query('tanggal_dari');
        $tanggalSampai = $request->query('tanggal_sampai');

        $guruQuery = Guru::query();

        if (auth()->user()->jurusan_id) {
            $guruQuery->where('jurusan_id', auth()->user()->jurusan_id);
        } elseif ($jurusanId) {
            $guruQuery->where('jurusan_id', $jurusanId);
        }

        if ($namaGuru) {
            $guruQuery->where(function ($query) use ($namaGuru) {
                $query->where('nama', 'like', "{$namaGuru}%")
                      ->orWhere('nama', 'like', "%{$namaGuru}%");
            })->orderByRaw("CASE WHEN nama LIKE ? THEN 0 ELSE 1 END", ["{$namaGuru}%"]);
        }

        $guruQuery->orderBy('nama');

        $paginatedGuru = $guruQuery->paginate(10)->withQueryString();
        $displayedGuruIds = $paginatedGuru->pluck('id')->toArray();

        $absensiQuery = Absensi::whereIn('guru_id', $displayedGuruIds);

        if ($tanggalDari) {
            $absensiQuery->whereDate('tanggal', '>=', $tanggalDari);
        }

        if ($tanggalSampai) {
            $absensiQuery->whereDate('tanggal', '<=', $tanggalSampai);
        }

        $absensiData = $absensiQuery->orderBy('tanggal')->get();
        $groupedAbsensi = $absensiData->groupBy('guru_id');

        $jumlahPerGuruRaw = JumlahPertemuan::whereIn('guru_id', $displayedGuruIds)->get();
        $jumlahPerGuru = $jumlahPerGuruRaw->groupBy('guru_id')->map(function ($items) {
            return $items->sortByDesc('updated_at')->first();
        });

        $jurusanList = auth()->user()->jurusan_id
            ? Jurusan::where('id', auth()->user()->jurusan_id)->get()
            : Jurusan::orderBy('nama')->get();

        // Tambahkan penentuan variabel jurusan
        $jurusan = null;
        if (auth()->user()->jurusan_id) {
            $jurusan = Jurusan::find(auth()->user()->jurusan_id);
        } elseif ($jurusanId) {
            $jurusan = Jurusan::find($jurusanId);
        }

        return view('pengawas.absensi.semua', [
            'paginatedGuru' => $paginatedGuru,
            'semuaGuru' => $paginatedGuru,
            'groupedAbsensi' => $groupedAbsensi,
            'jumlahPerGuru' => $jumlahPerGuru,
            'jurusanList' => $jurusanList,
            'jurusanId' => $jurusanId,
            'jurusan' => $jurusan, // <-- tambahkan ini
        ]);
    }


    public function kirimWa($guruId, Request $request)
    {
        $guru = Guru::findOrFail($guruId);

        // Ambil daftar tanggal absensi guru (distinct, urut terbaru)
        $tanggalList = Absensi::where('guru_id', $guruId)
        ->orderBy('tanggal', 'desc')
        ->pluck('tanggal')
        ->map(function ($tgl) {
            return \Carbon\Carbon::parse($tgl)->format('Y-m-d');
        })
        ->unique()
        ->values();


        // Kalau belum pilih tanggal → tampilkan form popup
        if (!$request->filled('tanggal')) {
            return view('pengawas.absensi.kirim-wa', compact('guru', 'tanggalList'));
        }

        // Cari data absensi berdasarkan tanggal terpilih
        $absensi = Absensi::where('guru_id', $guruId)
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        $tanggal = \Carbon\Carbon::parse($request->tanggal)->format('d/m/Y');
        $pesan = "Halo {$guru->nama},\nBerikut informasi absensi Anda:\nTanggal: {$tanggal}\n";
        $pesan .= $absensi ? "Status: {$absensi->status}" : "Status: Data absensi tidak ditemukan.";

        $pesanEncoded = urlencode($pesan);
        $nomor = preg_replace('/[^0-9]/', '', $guru->no_wa);

        return redirect()->away("https://wa.me/{$nomor}?text={$pesanEncoded}");
    }


    public function getTanggalByGuru($guruId, Request $request)
    {
        $jurusanId = $request->query('jurusan_id');

        $query = Absensi::where('guru_id', $guruId);

        if ($jurusanId) {
            $query->whereHas('guru.kelas', function ($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            });
        }

        // Ambil tanggal, keterangan, alasan
        $data = $query->orderBy('tanggal', 'asc')
            ->select('tanggal', 'keterangan', 'alasan')
            ->distinct()
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal'    => \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d'),
                    'keterangan' => $item->keterangan ?? '-',
                    'alasan'     => $item->alasan ?? '-',
                ];
            })
            ->values()
            ->toArray();

        return response()->json($data);
    }



}
