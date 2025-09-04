<?php

namespace App\Http\Controllers\Kelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Guru;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelasUser = auth()->user(); // user yang login
        $kelasId = $kelasUser->id;
        $jurusanId = $kelasUser->jurusan_id;

        $nama = $request->input('nama');
        $tanggalDari = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $queryGuru = Guru::query();

        // 🔒 Filter hanya guru dari jurusan yang sama dengan kelas
        if ($jurusanId) {
            $queryGuru->where('jurusan_id', $jurusanId);
        }

        if ($nama) {
            $queryGuru->where('nama', 'like', "%$nama%")
                ->orderByRaw("CASE WHEN LOWER(nama) LIKE ? THEN 0 ELSE 1 END", [strtolower($nama) . '%']);
        }

        $queryGuru->orderByRaw('LOWER(nama) ASC');

        $semuaGuru = $queryGuru->paginate(10)->withQueryString();
        $guruIds = $semuaGuru->pluck('id');

        $queryAbsensi = Absensi::with('guru')
            ->where('kelas_id', $kelasId)
            ->whereIn('guru_id', $guruIds);

        if ($tanggalDari && $tanggalSampai) {
            $queryAbsensi->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        } elseif ($tanggalDari) {
            $queryAbsensi->whereDate('tanggal', '>=', $tanggalDari);
        } elseif ($tanggalSampai) {
            $queryAbsensi->whereDate('tanggal', '<=', $tanggalSampai);
        }

        $absensis = $queryAbsensi->get();
        $groupedAbsensi = $absensis->groupBy('guru_id');

        return view('kelas.absensi.index', [
            'semuaGuru' => $semuaGuru,
            'groupedAbsensi' => $groupedAbsensi,
        ]);
    }

    public function create()
    {
        $kelasUser = auth()->user();
        $jurusanId = $kelasUser->jurusan_id;

        $daftarGuru = Guru::query()
            ->when($jurusanId, fn($q) => $q->where('jurusan_id', $jurusanId))
            ->select('id', 'nama')
            ->orderBy('nama')
            ->get();

        return view('kelas.absensi.create', compact('daftarGuru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'guru_id' => 'required|exists:gurus,id',
            'keterangan' => 'required|in:hadir,sakit,izin,alfa',
            'alasan' => 'nullable|string|max:255',
        ]);

        $kelasId = auth()->id();

        $cekDuplikat = Absensi::where('kelas_id', $kelasId)
            ->where('guru_id', $request->guru_id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($cekDuplikat) {
            return redirect()->back()->withInput()->with('error', 'Data absensi untuk guru ini pada tanggal tersebut sudah ada.');
        }

        $alasan = $request->alasan;
        if ($request->keterangan === 'izin' && (is_null($alasan) || trim($alasan) === '')) {
            $alasan = 'Belum Ada Alasan';
        }

        Absensi::create([
            'kelas_id' => $kelasId,
            'guru_id' => $request->guru_id,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'alasan' => $alasan,
        ]);

        return redirect()->route('kelas.absensi.index')->with('success', 'Absensi berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $absensi = Absensi::with('guru')->findOrFail($id);
        if ($absensi->kelas_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan mengedit data kelas lain.');
        }

        $jurusanId = auth()->user()->jurusan_id;
        $gurus = Guru::query()
            ->when($jurusanId, fn($q) => $q->where('jurusan_id', $jurusanId))
            ->get();

        return view('kelas.absensi.edit', compact('absensi', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:hadir,sakit,izin,alfa',
            'alasan' => 'nullable|string|max:255',
        ]);

        $absensi = Absensi::findOrFail($id);

        if ($absensi->kelas_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengubah data ini.');
        }

        $absensi->update([
            'guru_id' => $request->guru_id,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'alasan' => $request->keterangan === 'izin' ? $request->alasan : null,
        ]);

        return redirect()->route('kelas.absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        if ($absensi->kelas_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan menghapus data kelas lain.');
        }

        $absensi->delete();
        return redirect()->route('kelas.absensi.index')->with('success', 'Data berhasil dihapus.');
    }

    public function editMultiple($guruId)
    {
        $guru = Guru::findOrFail($guruId);
        $kelasId = auth()->id();

        $absensi = Absensi::where('guru_id', $guru->id)
            ->where('kelas_id', $kelasId)
            ->orderBy('tanggal')
            ->get();

        return view('kelas.absensi.edit', compact('guru', 'absensi'));
    }

    public function updateMultiple(Request $request, $guru_id)
    {
        $request->validate([
            'absensis' => 'required|array',
            'absensis.*.tanggal' => 'required|date',
            'absensis.*.keterangan' => 'nullable|string',
            'absensis.*.alasan' => 'nullable|string',
        ]);

        foreach ($request->absensis as $absensiData) {
            $keterangan = $absensiData['keterangan'] ?? null;
            $alasan = $absensiData['alasan'] ?? null;

            // Jika keterangan izin dan alasan kosong/null, isi dengan string default
            if ($keterangan === 'izin' && (is_null($alasan) || trim($alasan) === '')) {
                $alasan = 'Belum Ada Alasan';
            }

            Absensi::updateOrCreate(
                [
                    'id' => $absensiData['id'] ?? null,
                ],
                [
                    'kelas_id' => auth()->user()->id,
                    'guru_id' => $guru_id,
                    'tanggal' => $absensiData['tanggal'],
                    'keterangan' => $keterangan,
                    'alasan' => $alasan,
                    'jml_minggu' => $absensiData['jml_minggu'] ?? null,
                    'jml_pertemuan_per_minggu' => $absensiData['jml_pertemuan_per_minggu'] ?? null,
                ]
            );
        }

        return redirect()->route('kelas.absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
    }


    public function destroyByGuru(Request $request, $guruId)
    {
        $kelasId = auth()->id();
        $tanggal = $request->input('tanggal');

        Absensi::where('guru_id', $guruId)
            ->where('kelas_id', $kelasId)
            ->where('tanggal', $tanggal)
            ->delete();

        return back()->with('success', 'Absensi tanggal ' . $tanggal . ' berhasil dihapus.');
    }


    public function kirimKonfirmasi(Request $request, $guruId)
    {
        $guru = Guru::findOrFail($guruId);
        $kelasId = auth()->id();

        if (empty($guru->no_hp)) {
            return response()->json(['error' => 'Nomor WhatsApp guru belum tersedia.']);
        }

        $noHp = preg_replace('/[^0-9]/', '', $guru->no_hp);
        if (substr($noHp, 0, 1) == '0') {
            $noHp = '62' . substr($noHp, 1);
        }

        $tanggal = $request->input('tanggal');
        if (!$tanggal) {
            return response()->json(['error' => 'Silakan pilih tanggal absensi.']);
        }

        if ($tanggal === 'semua') {
            // Ambil absensi milik kelas yang login saja
            $absensis = Absensi::where('guru_id', $guru->id)
                ->where('kelas_id', $kelasId)
                ->get();

            if ($absensis->isEmpty()) {
                return response()->json(['error' => 'Data absensi kosong.']);
            }

            $pesan = "Halo {$guru->nama}, berikut ringkasan semua absensi Anda:\n";
            foreach ($absensis as $absen) {
                $tgl = Carbon::parse($absen->tanggal)->format('Y-m-d');
                $pesan .= "- {$tgl}: {$absen->keterangan}";
                if ($absen->keterangan === 'izin' && $absen->alasan) {
                    $pesan .= " (Alasan: {$absen->alasan})";
                }
                $pesan .= "\n";
            }
        } else {
            // Ambil absensi milik kelas yang login dan tanggal tertentu
            $absen = Absensi::where('guru_id', $guru->id)
                            ->where('kelas_id', $kelasId)
                            ->whereDate('tanggal', $tanggal)
                            ->first();

            if (!$absen) {
                return response()->json(['error' => "Tidak ditemukan absensi pada tanggal {$tanggal}."]);
            }

            $pesan = "Halo {$guru->nama}, konfirmasi absensi Anda pada tanggal {$tanggal}: Keterangan {$absen->keterangan}";
            if ($absen->keterangan === 'izin' && $absen->alasan) {
                $pesan .= " dengan alasan: {$absen->alasan}";
            }
            $pesan .= ".";
        }

        $urlWa = "https://wa.me/{$noHp}?text=" . urlencode($pesan);

        return response()->json(['wa_link' => $urlWa]);
    }

}
