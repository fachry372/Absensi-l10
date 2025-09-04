@extends('layouts.app')

@section('header')
    <h1 class="text-xl font-bold">Absensi Kelas: {{ $kelasUser->name }}</h1>
@endsection

@section('content')

@if (isset($jurusan))
    <div class="mb-4">
        <a href="{{ route('pengawas.absensi.index', ['jurusan_id' => $jurusan->id]) }}"
            class="inline-block bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800 transition">
            ← Kembali ke Pilih Kelas
        </a>
    </div>
@endif




<div class="max-w-7xl mx-auto mt-4 px-4">


    @if (session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

    {{-- Judul --}}
    <div class="text-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Data Absensi Guru</h2>
    </div>

    {{-- Filter Form --}}
    <form id="filterForm" method="GET" action="{{ route('pengawas.absensi.show', ['kelas' => $kelasUser->id]) }}"
        class="mb-6 bg-white p-4 rounded shadow space-y-4 md:space-y-0 md:flex md:flex-wrap md:items-end md:gap-4">

        <div class="flex-1 min-w-[200px]">
            <label for="nama_guru" class="block text-sm font-medium text-gray-700 mb-1">Cari Nama Guru</label>
            <input type="text" name="nama_guru" id="nama_guru"
                value="{{ request('nama_guru', '') }}"
                placeholder="Masukkan nama guru..."
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="min-w-[180px]">
            <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dari</label>
            <input type="date" name="tanggal_dari" id="tanggal_dari"
                value="{{ request('tanggal_dari', '') }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="min-w-[180px]">
            <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" id="tanggal_sampai"
                value="{{ request('tanggal_sampai', '') }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="flex items-center gap-2 mt-4 md:mt-0 ml-auto">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                Cari
            </button>

            <a href="{{ route('pengawas.absensi.show', $kelasUser->id) }}"
                class="px-4 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
                Reset Filter
            </a>


            {{-- <a href="{{ route('pengawas.absensi.export', ['kelas' => $kelasUser->id]) . '?' . http_build_query(request()->only(['tanggal_dari', 'tanggal_sampai', 'nama_guru'])) }}"
                class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                Export Excel
            </a> --}}
        </div>
    </form>


    {{-- Tabel Absensi --}}
    <div class="overflow-x-auto text-center">
        <table class="min-w-full bg-white rounded-lg shadow-lg border border-gray-300">
            <thead class="bg-blue-100 text-gray-800 text-sm uppercase tracking-wider">
                <tr>
                    <th class="p-3 text-left border-b border-gray-400">No</th>
                    <th class="p-3 text-left border-b border-gray-400">Nama Guru</th>
                    <th class="p-3 text-left border-b border-gray-400">Tanggal</th>
                    <th class="p-3 text-left border-b border-gray-400">Jml Minggu</th>
                    <th class="p-3 text-left border-b border-gray-400">Jml Pertemuan</th>
                    <th class="p-3 text-left border-b border-gray-400">Keterangan</th>
                    <th class="p-3 text-left border-b border-gray-400">Alasan</th>

                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse($semuaGuru as $index => $guru)
                    @php
                        $absensiList = $groupedAbsensi[$guru->id] ?? collect();
                        $sorted = $absensiList->sortBy('tanggal')->values();
                        $no = ($paginatedGuru->currentPage() - 1) * $paginatedGuru->perPage() + $index + 1;
                    @endphp

                    @if ($sorted->count() > 0)
                        @foreach($sorted as $i => $absensi)
                            @php $tanggal = \Carbon\Carbon::parse($absensi->tanggal); @endphp
                            <tr class="border-b border-gray-300 hover:bg-blue-50">
                                @if ($i === 0)
                                    <td class="p-3 border-r border-gray-200 align-top" rowspan="{{ $sorted->count() }}">{{ $no }}</td>
                                    <td class="p-3 text-gray-800 border-r border-gray-200 align-top font-medium" rowspan="{{ $sorted->count() }}">
                                        {{ $guru->nama }}
                                    </td>
                                @endif
                                <td class="p-3 border-r border-gray-200">{{ $tanggal->format('d/m/Y') }}</td>
                                @php
                                    $jumlah = $jumlahPerGuru[$guru->id] ?? null;
                                @endphp
                                <td class="p-3 border-r border-gray-200">{{ $jumlah?->jml_minggu ?? '-' }}</td>
                                <td class="p-3 border-r border-gray-200">{{ $jumlah?->jml_pertemuan_per_minggu ?? '-' }}</td>
                                <td class="p-3 border-r border-gray-200">{{ ucfirst($absensi->keterangan) }}</td>
                                <td class="p-3 border-r border-gray-200">{{ $absensi->alasan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        @php $jumlah = $jumlahPerGuru[$guru->id] ?? null; @endphp
                        <tr class="border-b border-gray-300 hover:bg-blue-50">
                            <td class="p-3 border-r border-gray-200">{{ $no }}</td>
                            <td class="p-3 border-r border-gray-200 text-gray-800 font-medium">{{ $guru->nama }}</td>
                            <td class="p-3 border-r border-gray-200 text-center">-</td>
                            <td class="p-3 border-r border-gray-200">{{ $jumlah?->jml_minggu ?? '-' }}</td>
                            <td class="p-3 border-r border-gray-200">{{ $jumlah?->jml_pertemuan_per_minggu ?? '-' }}</td>
                            <td class="p-3 border-r border-gray-200 text-center">-</td>
                            <td class="p-3 border-r border-gray-200 text-center">-</td>
                        </tr>
                    @endif

                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500 italic">Tidak ada data guru ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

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



</div>
@endsection
