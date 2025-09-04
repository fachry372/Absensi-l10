@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')




<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Judul --}}
    <div class="text-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Data Jurusan</h2>
    </div>

 {{-- Filter dan Tombol Tambah --}}
<div class="p-4 bg-blue-50 border border-gray-200 rounded mb-6 overflow-x-auto">
    <form method="GET" action="{{ route('pengawas.jurusan.index') }}"
          class="flex flex-wrap items-end gap-4 min-w-[800px]">

        {{-- Input Pencarian --}}
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="text-sm text-gray-700 block mb-1">Nama Jurusan</label>
            <input
                type="text"
                name="search"
                id="search"
                value="{{ request('search') }}"
                placeholder="Cari nama jurusan..."
                class="w-full  px-3 py-2 border border-gray-300 rounded shadow-sm text-sm focus:outline-none focus:ring focus:border-blue-400"
            />
        </div>

        {{-- Tombol Cari --}}
        <div>
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition whitespace-nowrap">
                Cari
            </button>
        </div>

        {{-- Tombol Reset --}}
        @if(request('search'))
            <div>
                <a href="{{ route('pengawas.jurusan.index') }}"
                   class="text-sm text-blue-600 hover:underline block mt-2 md:mt-0 whitespace-nowrap">
                    Reset
                </a>
            </div>
        @endif

        {{-- Tombol Tambah Jurusan --}}
        <div class="ml-auto">
            <a href="{{ route('pengawas.jurusan.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm block whitespace-nowrap">
                + Tambah Jurusan
            </a>
        </div>
    </form>
</div>


    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
    {{ session('error') }}
</div>
@endif

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-300 rounded-md shadow-sm text-center">
            <thead class="bg-blue-100 text-gray-800 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3 border border-gray-300 text-center">No</th>
                    <th class="px-4 py-3 border border-gray-300 text-left">Nama Jurusan</th>
                    <th class="px-4 py-3 border border-gray-300 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jurusan as $j)
                    <tr class="even:bg-gray-50 odd:bg-white hover:bg-blue-50">
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            {{ ($jurusan->currentPage() - 1) * $jurusan->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-4 py-3 border border-gray-300 text-left">{{ $j->nama }}</td>
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('pengawas.jurusan.edit', $j->id) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('pengawas.jurusan.destroy', $j->id) }}" method="POST"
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
                        <td colspan="3" class="text-center px-4 py-4 text-gray-500">
                            Belum ada data jurusan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($jurusan->hasPages())
        <div class="mt-6 flex flex-col items-center justify-center gap-2">

            {{-- Info jumlah data --}}
            <div class="text-sm text-gray-600">
                Menampilkan
                <span class="font-semibold">{{ $jurusan->firstItem() }}</span>
                sampai
                <span class="font-semibold">{{ $jurusan->lastItem() }}</span>
                dari
                <span class="font-semibold">{{ $jurusan->total() }}</span> jurusan
            </div>

            {{-- Navigasi halaman --}}
            <div class="flex flex-wrap justify-center gap-1">
                {{-- Tombol Sebelumnya --}}
                @if ($jurusan->onFirstPage())
                    <span class="px-3 py-2 text-sm text-gray-400 border border-gray-300 bg-white rounded-l cursor-not-allowed">←</span>
                @else
                    <a href="{{ $jurusan->previousPageUrl() }}"
                       class="px-3 py-2 text-sm text-blue-600 border border-gray-300 bg-white hover:bg-blue-100 rounded-l">
                        ←
                    </a>
                @endif

                {{-- Tombol halaman --}}
                @foreach ($jurusan->getUrlRange(1, $jurusan->lastPage()) as $page => $url)
                    @if ($page == $jurusan->currentPage())
                        <span class="px-3 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-2 text-sm text-blue-600 border border-gray-300 bg-white hover:bg-blue-100">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Tombol Selanjutnya --}}
                @if ($jurusan->hasMorePages())
                    <a href="{{ $jurusan->nextPageUrl() }}"
                       class="px-3 py-2 text-sm text-blue-600 border border-gray-300 bg-white hover:bg-blue-100 rounded-r">
                        →
                    </a>
                @else
                    <span class="px-3 py-2 text-sm text-gray-400 border border-gray-300 bg-white rounded-r cursor-not-allowed">→</span>
                @endif
            </div>
        </div>
    @endif

    </div>
</div>
@endsection
