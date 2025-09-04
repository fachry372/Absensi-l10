

@extends('layouts.app')

@section('header')
    <h1 class="text-xl font-bold">Absensi Semua Kelas</h1>
@endsection

@section('content')

{{-- Tombol Navigasi Kembali --}}
<a href="{{ route('pengawas.absensi.index') }}"
   class="inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
    ← Kembali ke {{ is_null(auth()->user()->jurusan_id) ? 'Pilih Jurusan' : 'Pilih Kelas' }}
</a>





<div class="max-w-7xl mx-auto mt-4 px-4">

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Data Absensi Guru</h2>
    </div>

    {{-- Filter --}}
<form id="filterForm" method="GET" action="{{ route('pengawas.absensi.semua') }}"
class="mb-6 bg-white p-4 rounded shadow space-y-4 md:flex md:flex-wrap md:items-end md:gap-4">

{{-- Nama Guru --}}
<div class="flex-1 min-w-[200px]">
  <label for="nama_guru" class="block text-sm font-medium text-gray-700 mb-1">Cari Nama Guru</label>
  <input type="text" name="nama_guru" id="nama_guru"
         value="{{ request('nama_guru', '') }}"
         placeholder="Masukkan nama guru..."
         class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
</div>

{{-- Tanggal Dari --}}
<div class="min-w-[180px]">
  <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dari</label>
  <input type="date" name="tanggal_dari" id="tanggal_dari"
         value="{{ request('tanggal_dari', '') }}"
         class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
</div>

{{-- Tanggal Sampai --}}
<div class="min-w-[180px]">
  <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sampai</label>
  <input type="date" name="tanggal_sampai" id="tanggal_sampai"
         value="{{ request('tanggal_sampai', '') }}"
         class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
</div>
@php
    $daftarJurusan = \App\Models\Jurusan::orderBy('nama')->get();
    $selectedJurusanId = request('jurusan_id');
@endphp

@if (auth()->user()->role === 'pengawas' && !auth()->user()->jurusan_id)
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Jurusan (opsional)</label>
        <select name="jurusan_id" class="w-full border px-3 py-2 rounded">
            <option value="">--Semua Jurusan--</option>
            @foreach ($daftarJurusan as $jurusan)
                <option value="{{ $jurusan->id }}" {{ $jurusan->id == $selectedJurusanId ? 'selected' : '' }}>
                    {{ $jurusan->nama }}
                </option>
            @endforeach
        </select>
    </div>
@endif



{{-- Tombol Aksi --}}
<div class="flex items-center gap-2 mt-4 md:mt-0 ml-auto">

  {{-- Tombol Cari --}}
  <button type="submit"
          class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
      Cari
  </button>

  {{-- Tombol Reset --}}
  <a href="{{ route('pengawas.absensi.semua') }}"
     class="px-4 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
      Reset Filter
  </a>

  {{-- Tombol Export --}}
  <button type="button"
          onclick="document.getElementById('exportModal').showModal()"
          class="px-4 py-2 bg-green-500 text-white text-sm rounded hover:bg-green-600">
      Export Absensi
  </button>
</div>

</form>




<dialog id="exportModal" class="rounded-md p-6 bg-white shadow-md w-full max-w-md">
    <form id="exportForm" method="GET" action="{{ route('pengawas.absensi.exportAll') }}" onsubmit="return setExportDates(this)">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 text-center">Form Export Excel Absensi Guru</h2>

        <input type="hidden" name="tanggal_dari">
        <input type="hidden" name="tanggal_sampai">

        @php
        $user = auth()->user();
        $daftarJurusan = \App\Models\Jurusan::orderBy('nama')->get();
    @endphp

    {{-- Jika pengawas belum memiliki jurusan, tampilkan dropdown --}}
    @if ($user->role === 'pengawas' && !$user->jurusan)
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Jurusan</label>
            <select name="jurusan_id" required class="w-full border px-3 py-2 rounded">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($daftarJurusan as $jurusan)
                    <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                @endforeach
            </select>
        </div>

    {{-- Jika pengawas sudah memiliki jurusan, tampilkan readonly dan hidden input --}}
    @elseif ($user->role === 'pengawas' && $user->jurusan)
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
            <input type="text" class="w-full border px-3 py-2 rounded bg-gray-100 cursor-not-allowed" value="{{ $user->jurusan->nama }}" disabled>
            <input type="hidden" name="jurusan_id" value="{{ $user->jurusan_id }}">
        </div>
    @endif


    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Bulan</label>
        <input type="month" id="bulanInput" name="bulan" required class="w-full border px-3 py-2 rounded">
        <p id="bulanDisplay" class="mt-2 text-gray-600 font-semibold"></p>
    </div>
        <div class="flex justify-end gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Export
            </button>
            <button type="button" onclick="document.getElementById('exportModal').close()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Batal
            </button>
        </div>
    </form>
</dialog>



    {{-- Table --}}
    <div class="overflow-x-auto text-center">
        <table class="min-w-full bg-white rounded-lg shadow border border-gray-300">
            <thead class="bg-blue-100 text-gray-800 text-sm uppercase tracking-wider">
                <tr>
                    <th class="p-3 text-left border-b">No</th>
                    <th class="p-3 text-left border-b">Nama Guru</th>
                    <th class="p-3 text-left border-b">Tanggal</th>
                    <th class="p-3 text-left border-b">Jml Minggu</th>
                    <th class="p-3 text-left border-b">Jml Pertemuan</th>
                    <th class="p-3 text-left border-b">Keterangan</th>
                    <th class="p-3 text-left border-b">Alasan</th>
                    <th class="p-3 text-left border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($semuaGuru as $index => $guru)
                @php
                    $absensiList = $groupedAbsensi[$guru->id] ?? collect();
                    $sorted = $absensiList->sortBy('tanggal')->values();
                    $no = ($paginatedGuru->currentPage() - 1) * $paginatedGuru->perPage() + $index + 1;
                    $jumlah = $jumlahPerGuru[$guru->id] ?? null;
                @endphp

                @if ($sorted->count() > 0)
                    @foreach($sorted as $i => $absensi)
                        @php $tanggal = \Carbon\Carbon::parse($absensi->tanggal); @endphp
                        <tr class="border-b hover:bg-blue-50">
                            @if ($i === 0)
                            <td class="p-3 align-top border-r" rowspan="{{ $sorted->count() }}">{{ $no }}</td>
                            <td class="p-3 align-top font-medium text-left border-r" rowspan="{{ $sorted->count() }}">{{ $guru->nama }}</td>
                            @endif
                            <td class="p-3 border-r">{{ $tanggal->format('d/m/Y') }}</td>
                            <td class="p-3 border-r">{{ $jumlah?->jml_minggu ?? '-' }}</td>
                            <td class="p-3 border-r">{{ $jumlah?->jml_pertemuan_per_minggu ?? '-' }}</td>
                            <td class="p-3 border-r">{{ ucfirst($absensi->keterangan) }}</td>
                            <td class="p-3 border-r">{{ $absensi->alasan ?? '-' }}</td>
                            {{-- Kolom aksi selalu muncul, dan rowspan sesuai jumlah absensi --}}
                            @if ($i === 0)
                            <td class="p-3 text-center align-middle border-r" rowspan="{{ $sorted->count() }}">
                                <div class="flex flex-col md:flex-row gap-2 justify-center items-center">
                                    <a href="{{ route('pengawas.absensi.inputJml', ['guru' => $guru->id, 'redirect_to' => 'showAll']) }}"
                                       class="text-blue-600 hover:underline font-medium text-sm">Input</a>
                                    <button class="px-3 py-1 rounded kirim-wa-btn bg-green-500 hover:bg-green-600 text-white text-sm"
                                        data-guru-id="{{ $guru->id }}"
                                        data-jurusan-id="{{ $guru->kelas?->jurusan_id ?? '' }}"
                                        data-wa="{{ $guru->no_hp ?? '' }}">Kirim WhatsApp</button>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                @else
                    {{-- Tidak ada absensi, tampil satu baris dengan tombol --}}
                    <tr class="border-b hover:bg-blue-50">
                        <td class="p-3 border-r">{{ $no }}</td>
                        <td class="p-3 border-r font-medium text-left">{{ $guru->nama }}</td>
                        <td class="p-3 border-r">-</td>
                        <td class="p-3 border-r">{{ $jumlah?->jml_minggu ?? '-' }}</td>
                        <td class="p-3 border-r">{{ $jumlah?->jml_pertemuan_per_minggu ?? '-' }}</td>
                        <td class="p-3 border-r">-</td>
                        <td class="p-3 border-r">-</td>
                        {{-- Kolom aksi, selalu muncul --}}
                        <td class="p-3 text-center align-middle border-r" rowspan="1">
                            <div class="flex flex-col md:flex-row gap-2 justify-center items-center">
                                <a href="{{ route('pengawas.absensi.inputJml', ['guru' => $guru->id, 'redirect_to' => 'showAll']) }}"
                                   class="text-blue-600 hover:underline font-medium text-sm">Input</a>
                                <button class="px-3 py-1 rounded kirim-wa-btn bg-green-500 hover:bg-green-600 text-white text-sm"
                                    data-guru-id="{{ $guru->id }}"
                                    data-jurusan-id="{{ $guru->kelas?->jurusan_id ?? '' }}"
                                    data-wa="{{ $guru->no_hp ?? '' }}">Kirim WhatsApp</button>
                            </div>
                        </td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="8" class="p-4 text-center text-gray-500 italic">Tidak ada data guru ditemukan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>


    <dialog id="waModal" class="rounded-md p-4 sm:p-5 bg-white shadow-md w-full max-w-md">
        <form id="waForm" method="GET" class="space-y-3">
            <h2 class="text-lg font-semibold text-gray-800 text-center">Kirim WhatsApp</h2>
            <p class="text-sm"><strong>Nama Guru:</strong> <span id="waGuruNama"></span></p>

            <input type="hidden" name="guru_id">
            <input type="hidden" name="jurusan_id">
            <input type="hidden" name="no_hp">

            <!-- Daftar Tanggal -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Tanggal</label>
                <div id="waTanggalList" class="space-y-2"></div>

                <!-- Pilih Semua -->
                <label class="flex items-center gap-2 mt-2 text-sm font-medium text-blue-600 cursor-pointer">
                    <input type="checkbox" id="selectAllTanggal">
                    Pilih Semua
                </label>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    Kirim
                </button>
                <button type="button" onclick="waModal.close()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </form>
    </dialog>


    {{-- Pagination --}}
  {{-- Custom Pagination --}}
@if ($paginatedGuru->hasPages())

<div class="mt-6 text-center">
    <div class="text-sm text-gray-600 mb-2">
        Menampilkan {{ $paginatedGuru->firstItem() }} sampai {{ $paginatedGuru->lastItem() }} dari {{ $paginatedGuru->total() }} data
    </div>

    <div class="flex justify-center">
        <nav class="inline-flex rounded-md shadow-sm bg-blue-50 px-4 py-3 space-x-1" role="navigation" aria-label="Pagination">
            {{-- Previous --}}
            @if ($paginatedGuru->onFirstPage())
                <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-l-md cursor-not-allowed">←</span>
            @else
                <a href="{{ $paginatedGuru->previousPageUrl() }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-l-md hover:bg-blue-100">←</a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($paginatedGuru->links()->elements[0] as $page => $url)
                @if ($page == $paginatedGuru->currentPage())
                    <span class="px-3 py-2 text-sm text-white bg-blue-600 border border-blue-600">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white hover:bg-blue-100">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginatedGuru->hasMorePages())
                <a href="{{ $paginatedGuru->nextPageUrl() }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-r-md hover:bg-blue-100">→</a>
            @else
                <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-r-md cursor-not-allowed">→</span>
            @endif
        </nav>
    </div>
</div>
@endif

<script>
  function setExportDates(form) {
    const bulan = form.bulan.value;
    if (!bulan) {
        alert("Silakan pilih bulan terlebih dahulu.");
        return false;
    }

    const [year, month] = bulan.split('-');
    const tanggalDari = `${year}-${month}-01`;
    const tanggalSampai = new Date(year, month, 0).toISOString().slice(0, 10); // akhir bulan

    // Set nilai input hidden
    form.querySelector('input[name="tanggal_dari"]').value = tanggalDari;
    form.querySelector('input[name="tanggal_sampai"]').value = tanggalSampai;

    // Debug log (hapus nanti)
    // console.log({ tanggalDari, tanggalSampai });

    return true;
}




    if (!HTMLDialogElement.prototype.showModal) {
        alert("Browser Anda tidak mendukung fitur modal. Gunakan Chrome terbaru.");
    }


    document.addEventListener('DOMContentLoaded', function () {
    const waModal = document.getElementById('waModal');
    const waForm = document.getElementById('waForm');
    const waTanggalList = document.getElementById('waTanggalList');
    const waGuruNamaSpan = document.getElementById('waGuruNama');
    const selectAllTanggal = document.getElementById('selectAllTanggal');

    // Buka modal saat klik tombol kirim WA
    document.querySelectorAll('.kirim-wa-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nomorWA = this.getAttribute('data-wa');
            const guruId = this.getAttribute('data-guru-id');
            const jurusanId = this.getAttribute('data-jurusan-id');
            const guruNama = this.closest('tr').querySelector('td:nth-child(2)').textContent.trim();

            if (!nomorWA) {
                alert('Guru ini belum memiliki nomor HP atau WhatsApp.');
                return;
            }

            waGuruNamaSpan.textContent = guruNama;
            waTanggalList.innerHTML = '';
            selectAllTanggal.checked = false;

            // Ambil data tanggal dari API
            fetch(`/pengawas/absensi/tanggal/${guruId}?jurusan_id=${jurusanId}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        const tanggalStr = (typeof item === 'string') ? item : (item.tanggal ?? '');
                        const keterangan = item?.keterangan ?? '-';
                        const alasan = item?.alasan ?? '-';
                        if (!tanggalStr) return;

                        const div = document.createElement('div');
                        div.className = "border rounded p-2";
                        div.innerHTML = `
                            <label class="flex items-start gap-2 text-sm">
                                <input type="checkbox" name="tanggal" value="${tanggalStr}" data-keterangan="${keterangan}" data-alasan="${alasan}">
                                <span>
                                    ${tanggalStr}
                                    <br><span class="text-gray-500">Ket: ${keterangan}</span>
                                    ${alasan && alasan !== '-' ? `<br><span class="text-gray-500">Alasan: ${alasan}</span>` : ''}
                                </span>
                            </label>
                        `;
                        waTanggalList.appendChild(div);
                    });
                })
                .catch(err => {
                    console.error('Gagal mengambil tanggal:', err);
                    alert('Gagal memuat daftar tanggal absensi.');
                });

            // Set hidden inputs
            waForm.querySelector('input[name="guru_id"]').value = guruId;
            waForm.querySelector('input[name="jurusan_id"]').value = jurusanId;
            waForm.querySelector('input[name="no_hp"]').value = nomorWA;

            waModal.showModal();
        });
    });

    // Pilih semua toggle
    selectAllTanggal.addEventListener('change', function () {
        const checkboxes = waTanggalList.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Kirim WA
    waForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const nomorWA = this.querySelector('input[name="no_hp"]').value;
    const guruNama = waGuruNamaSpan.textContent.trim();
    const selected = Array.from(this.querySelectorAll('input[name="tanggal"]:checked'));

    if (selected.length === 0) {
        alert('Pilih minimal satu tanggal.');
        return;
    }

    // Awal pesan formal
    let pesan = `Yth. Bapak/Ibu ${guruNama},%0A%0A`;

// Cek jumlah tanggal yang dipilih
if (selected.length === 1) {
    pesan += `Berdasarkan data absensi, tercatat bahwa pada tanggal berikut Bapak/Ibu tidak hadir:%0A`;
} else {
    pesan += `Berdasarkan data absensi, tercatat bahwa pada tanggal-tanggal berikut Bapak/Ibu tidak hadir:%0A`;
}

// Tambahkan daftar tanggal
selected.forEach(cb => {
    pesan += `%0A• ${cb.value} — Keterangan: ${cb.dataset.keterangan}`;
    if (cb.dataset.alasan && cb.dataset.alasan !== '-') {
        pesan += `, Alasan: ${cb.dataset.alasan}`;
    }
});

pesan += `%0A%0AMohon konfirmasi apakah informasi ini sudah benar. Terima kasih atas perhatian dan kerjasamanya.`;


    window.open(`https://wa.me/${nomorWA}?text=${pesan}`, '_blank');
    waModal.close();
});
});

</script>


</div>
@endsection
