@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Judul Tengah --}}
    <div class="text-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Data Guru</h2>
    </div>

{{-- Filter dan Tombol Tambah --}}
<div class="p-4 bg-blue-50 border border-gray-200 rounded mb-6 overflow-x-auto">
    <form method="GET" action="{{ route('pengawas.guru.index') }}"
          class="flex flex-wrap items-end gap-4 min-w-[800px]">

        {{-- Input Pencarian --}}
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="text-sm text-gray-700 block mb-1">Nama Guru</label>
            <input
                type="text"
                name="search"
                id="search"
                value="{{ request('search') }}"
                placeholder="Cari nama guru..."
                class="w-full px-3 py-2 border border-gray-300 rounded shadow-sm text-sm focus:outline-none focus:ring focus:border-blue-400"
            />
        </div>

        {{-- Dropdown Jurusan --}}
        @if(auth()->user()->role !== 'pengawas' || auth()->user()->jurusan_id === null)
            <div class="flex-1 min-w-[200px]">
                <label for="jurusan" class="text-sm text-gray-700 block mb-1">Jurusan</label>
                <select name="jurusan" id="jurusan"
                        class="w-full px-3 py-2 border border-gray-300 rounded shadow-sm text-sm focus:outline-none focus:ring focus:border-blue-400">
                    <option value="">Semua Jurusan</option>
                    @foreach ($jurusanList as $j)
                        <option value="{{ $j->id }}" {{ request('jurusan') == $j->id ? 'selected' : '' }}>
                            {{ $j->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- Tombol Cari --}}
        <div>
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition whitespace-nowrap">
                Cari
            </button>
        </div>

        {{-- Tombol Reset --}}
        @if(request('search') || request('jurusan'))
            <div>
                <a href="{{ route('pengawas.guru.index') }}"
                   class="text-sm text-blue-600 hover:underline block mt-2 md:mt-0 whitespace-nowrap">
                    Reset
                </a>
            </div>
        @endif

        {{-- Tombol Tambah Guru --}}
        <div class="ml-auto">
            <a href="{{ route('pengawas.guru.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm block whitespace-nowrap">
                + Tambah Guru
            </a>
        </div>
    </form>
</div>

    {{-- Notifikasi --}}
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Data Guru --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-300 rounded-md shadow-sm text-center">
            <thead class="bg-blue-100 text-gray-800 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3 border border-gray-300 text-center">No</th>
                    <th class="px-4 py-3 border border-gray-300 text-left">Nama</th>
                    {{-- <th class="px-4 py-3 border border-gray-300 text-left">NIP</th> --}}
                    <th class="px-4 py-3 border border-gray-300 text-left">Jurusan</th>
                    <th class="px-4 py-3 border border-gray-300 text-left">No HP</th> {{-- Kolom No HP baru --}}
                    <th class="px-4 py-3 border border-gray-300 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guru as $g)
                    <tr class="even:bg-gray-50 odd:bg-white hover:bg-blue-50">
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            {{ ($guru->currentPage() - 1) * $guru->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-4 py-3 border border-gray-300 text-left">{{ $g->nama }}</td>
                        {{-- <td class="px-4 py-3 border border-gray-300 text-left">{{ $g->nip }}</td> --}}
                        <td class="px-4 py-3 border border-gray-300 text-left">
                            {{ $g->jurusan->nama ?? '-' }}
                        </td>
                        <td class="px-4 py-3 border border-gray-300 text-left">
                            {{ $g->no_hp ?? '-' }}
                        </td> {{-- Tampilkan nomor HP --}}
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('pengawas.guru.edit', $g->id) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('pengawas.guru.destroy', $g->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-4 text-gray-500">
                            Belum ada data guru.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        {{-- Pagination --}}
        @if ($guru->hasPages())
            <div class="mt-6 flex flex-col items-center justify-center space-y-2">

                {{-- Teks Informasi --}}
                <div class="text-sm text-gray-600">
                    Menampilkan
                    <span class="font-medium">{{ $guru->firstItem() }}</span>
                    sampai
                    <span class="font-medium">{{ $guru->lastItem() }}</span>
                    dari
                    <span class="font-medium">{{ $guru->total() }}</span> guru
                </div>

                {{-- Navigasi Pagination --}}
                <nav class="inline-flex rounded-md shadow-sm bg-blue-50 px-4 py-3 space-x-1" role="navigation" aria-label="Pagination">

                    {{-- Tombol Sebelumnya --}}
                    @if ($guru->onFirstPage())
                        <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-l-md cursor-not-allowed">←</span>
                    @else
                        <a href="{{ $guru->previousPageUrl() }}"
                           class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-l-md hover:bg-blue-100 transition">
                            ←
                        </a>
                    @endif

                    {{-- Tombol Halaman --}}
                    @foreach ($guru->getUrlRange(1, $guru->lastPage()) as $page => $url)
                        @if ($page == $guru->currentPage())
                            <span class="px-3 py-2 text-sm text-white bg-blue-600 border border-blue-600">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white hover:bg-blue-100 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Tombol Selanjutnya --}}
                    @if ($guru->hasMorePages())
                        <a href="{{ $guru->nextPageUrl() }}"
                           class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-r-md hover:bg-blue-100 transition">
                            →
                        </a>
                    @else
                        <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-r-md cursor-not-allowed">→</span>
                    @endif

                </nav>
            </div>
        @endif
    </div>
</div>
@endsection
