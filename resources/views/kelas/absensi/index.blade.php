@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Data Absensi Kelas: {{ auth()->user()->kelas }}
    </h2>
@endsection


@section('content')


<div class="max-w-7xl mx-auto mt-6 px-4">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        {{-- Header --}}
        <div class="p-4 border-b border-gray-200 text-center bg-blue-50">
            <h3 class="text-2xl font-semibold text-gray-700">Daftar Absensi</h3>
        </div>

        @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

        {{-- Form Filter --}}
        <div class="p-6 bg-blue-50 border-b border-gray-200">
            <form method="GET" action="{{ route('kelas.absensi.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="nama" class="text-sm text-gray-700 block mb-1">Nama Guru</label>
                    <input type="text" name="nama" id="nama" value="{{ request('nama') }}"
                        placeholder="Cari nama guru"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm shadow-sm focus:ring focus:ring-blue-200 focus:outline-none" />
                </div>

                <div>
                    <label for="tanggal_dari" class="text-sm text-gray-700 block mb-1">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm shadow-sm focus:ring focus:ring-blue-200 focus:outline-none" />
                </div>

                <div>
                    <label for="tanggal_sampai" class="text-sm text-gray-700 block mb-1">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm shadow-sm focus:ring focus:ring-blue-200 focus:outline-none" />
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 shadow w-full">
                        Cari
                    </button>
                    <a href="{{ route('kelas.absensi.index') }}"
                        class="text-sm text-blue-600 hover:underline self-center">
                        Reset
                    </a>
                </div>
            </form>

               {{-- Tombol Kirim WA ke Semua Guru --}}
    {{-- <form method="POST" action="{{ route('kelas.absensi.kirimKonfirmasiSemua') }}" class="inline ml-2">
        @csrf
        <button type="submit"
            onclick="return confirm('Yakin kirim konfirmasi WA ke semua guru?')"
            class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 shadow">
            Kirim Konfirmasi ke Semua Guru
        </button>
    </form> --}}
        </div>

        {{-- Tabel Absensi --}}
        <div class="overflow-x-auto p-4 bg-white">
            <table class="min-w-full text-sm text-left text-gray-700 border border-gray-300 rounded-lg shadow-md">
                <thead class="bg-blue-100 text-gray-800 uppercase text-sm tracking-wide text-center">
                    <tr>
                        <th class="border border-gray-300 px-3 py-2">No</th>
                        <th class="border border-gray-300 px-3 py-2">Nama Guru</th>
                        <th class="border border-gray-300 px-3 py-2">Tanggal</th>
                        <th class="border border-gray-300 px-3 py-2">Keterangan</th>
                        <th class="border border-gray-300 px-3 py-2">Alasan</th>
                        <th class="border border-gray-300 px-3 py-2">Aksi</th>
                    </tr>
                </thead>


                <tbody class="text-center">
                    @php $no = $semuaGuru->firstItem(); @endphp
                    @forelse($semuaGuru as $guru)
                    @php
                        $absensiList = $groupedAbsensi->has($guru->id) ? $groupedAbsensi[$guru->id] : collect();
                        $sorted = $absensiList->sortBy('tanggal')->values();
                    @endphp

                    @if ($absensiList->count() > 0)
                        @foreach($sorted as $i => $absensi)
                            <tr class="even:bg-gray-50 odd:bg-white hover:bg-blue-50 border-b border-gray-200">
                                @if ($i === 0)
                                    <td class="border border-gray-300 px-3 py-2" rowspan="{{ $sorted->count() }}">{{ $no++ }}</td>
                                    <td class="border border-gray-300 px-3 py-2 font-medium text-gray-800" rowspan="{{ $sorted->count() }}">{{ $guru->nama }}</td>
                                @endif
                                <td class="border border-gray-300 px-3 py-2">{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}</td>
                                <td class="border border-gray-300 px-3 py-2">{{ ucfirst($absensi->keterangan) }}</td>
                                <td class="border border-gray-300 px-3 py-2">{{ $absensi->alasan ?? '-' }}</td>
                                @if ($i === 0)
                                    <td class="border border-gray-300 px-3 py-2" rowspan="{{ $sorted->count() }}">
                                        <a href="{{ route('kelas.absensi.editMultiple', $guru->id) }}"
                                            class="text-blue-600 hover:underline text-sm">
                                             Kelola Absensi
                                         </a>

                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr class="even:bg-gray-50 odd:bg-white hover:bg-blue-50 border-b border-gray-200">
                            <td class="border border-gray-300 px-3 py-2">{{ $no++ }}</td>
                            <td class="border border-gray-300 px-3 py-2 font-medium text-gray-800">{{ $guru->nama }}</td>
                            <td colspan="3" class="border border-gray-300 px-3 py-2 text-gray-500">Belum ada absensi</td>
                            <td class="border border-gray-300 px-3 py-2">
                                <a href="{{ route('kelas.absensi.editMultiple', $guru->id) }}"
                                    class="text-blue-600 hover:underline text-sm">
                                     Kelola Absensi
                                 </a>

                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-gray-500 italic text-center">
                            Tidak ada data guru yang sesuai dengan pencarian.
                        </td>
                    </tr>
                @endforelse

                </tbody>


            </table>

            @if ($semuaGuru->hasPages())
            <div class="mt-6 flex flex-col items-center">
                {{-- Info jumlah data --}}
                <div class="text-sm text-gray-700 text-center mb-2">
                    Menampilkan
                    <span class="font-semibold">{{ $semuaGuru->firstItem() }}</span>
                    sampai
                    <span class="font-semibold">{{ $semuaGuru->lastItem() }}</span>
                    dari
                    <span class="font-semibold">{{ $semuaGuru->total() }}</span>
                    hasil
                </div>




                {{-- Navigation --}}
                <nav class="inline-flex rounded-md shadow-sm bg-blue-50 px-4 py-3 space-x-1" role="navigation" aria-label="Pagination">
                    {{-- Previous --}}
                    @if ($semuaGuru->onFirstPage())
                        <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-l-md cursor-not-allowed">←</span>
                    @else
                        <a href="{{ $semuaGuru->previousPageUrl() }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-l-md hover:bg-blue-100">←</a>
                    @endif

                    {{-- Pages --}}
                    @foreach ($semuaGuru->links()->elements[0] as $page => $url)
                        @if ($page == $semuaGuru->currentPage())
                            <span class="px-3 py-2 text-sm text-white bg-blue-600 border border-blue-600">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white hover:bg-blue-100">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($semuaGuru->hasMorePages())
                        <a href="{{ $semuaGuru->nextPageUrl() }}" class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-r-md hover:bg-blue-100">→</a>
                    @else
                        <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-r-md cursor-not-allowed">→</span>
                    @endif
                </nav>
            </div>
        @endif


        </div>

    </div>
</div>
@endsection
