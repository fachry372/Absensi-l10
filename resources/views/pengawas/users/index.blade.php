@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Judul Halaman --}}
    <div class="text-center mb-4">
        <h1 class="text-xl font-semibold text-gray-800">Data User</h1>
    </div>

{{-- Filter dan Tombol Tambah --}}
<div class="p-4 bg-blue-50 border border-gray-200 rounded mb-6 overflow-x-auto">
    <form method="GET" action="{{ route('pengawas.users.index') }}"
          class="flex flex-wrap items-end gap-4 min-w-[800px]">

        {{-- Input Pencarian --}}
        <div class="flex-1 min-w-[200px]">
            <label for="search" class="text-sm text-gray-700 block mb-1">Nama User</label>
            <input
                type="text"
                name="search"
                id="search"
                value="{{ request('search') }}"
                placeholder="Cari nama user..."
                class="w-full px-3 py-2 border border-gray-300 rounded shadow-sm text-sm focus:outline-none focus:ring focus:border-blue-400"
            />
        </div>

        {{-- Dropdown Jurusan (hanya tampil jika akun login tidak punya jurusan) --}}
        @if(!auth()->user()->jurusan_id)
            <div class="min-w-[200px]">
                <label for="jurusan_id" class="text-sm text-gray-700 block mb-1">Jurusan</label>
                <select
                    name="jurusan_id"
                    id="jurusan_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded shadow-sm text-sm focus:outline-none focus:ring focus:border-blue-400"
                >
                    <option value="">-- Semua Jurusan --</option>
                    @foreach($jurusanList as $jurusan)
                        <option value="{{ $jurusan->id }}" {{ request('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                            {{ $jurusan->nama }}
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
        @if(request('search') || request('jurusan_id'))
            <div>
                <a href="{{ route('pengawas.users.index') }}"
                   class="text-sm text-blue-600 hover:underline block mt-2 md:mt-0 whitespace-nowrap">
                    Reset
                </a>
            </div>
        @endif

        {{-- Tombol Tambah User --}}
        <div class="ml-auto">
            <a href="{{ route('pengawas.users.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm block whitespace-nowrap">
                + Tambah User
            </a>
        </div>
    </form>
</div>



    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel data --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-300 rounded-md shadow-sm">
            <thead class="bg-blue-100 text-gray-800 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3 border border-gray-300 text-center">No</th>
                    <th class="px-4 py-3 border border-gray-300 text-left">Nama</th>
                    <th class="px-4 py-3 border border-gray-300 text-left">Email</th>
                    <th class="px-4 py-3 border border-gray-300 text-center">Jurusan</th>

                    <th class="px-4 py-3 border border-gray-300 text-center">Role</th>

                    {{-- <th class="px-4 py-3 border border-gray-300">Kelas</th> --}}
                    <th class="px-4 py-3 border border-gray-300 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    <tr class="even:bg-gray-50 odd:bg-white hover:bg-blue-50">
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
                        </td>
                        <td class="px-4 py-3 border border-gray-300">{{ $user->name }}</td>
                        <td class="px-4 py-3 border border-gray-300">{{ $user->email }}</td>
                        <td class="px-4 py-3 border border-gray-300 text-center">
                            {{ $user->jurusan->nama ?? '-' }}
                        </td>


                        <td class="px-4 py-3 border border-gray-300 text-center">{{ $user->role }}</td>
                        {{-- <td class="px-4 py-3 border border-gray-300">{{ $user->kelas ?? '-' }}</td> --}}
                        <td class="px-4 py-3 border border-gray-300 text-center whitespace-nowrap">
                            <div class="flex justify-center gap-3">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('pengawas.users.edit', $user) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                   Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('pengawas.users.destroy', $user) }}" method="POST"
                                      class="inline-block ml-2"
                                      onsubmit="return confirm('{{ $user->id === auth()->id() ? 'Akun ini sedang login dan akan otomatis logout jika dihapus. Yakin ingin lanjut?' : 'Yakin ingin menghapus user ini?' }}')">

                                    @csrf
                                    @method('DELETE')

                                    @if($user->role === 'pengawas' && $user->jurusan_id === null)
                                        <button type="button" disabled
                                            class="text-gray-400 cursor-not-allowed">
                                            Hapus
                                        </button>
                                    @else
                                        <button type="submit" class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-4 text-gray-500 border border-gray-300">
                            Tidak ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if ($users->hasPages())
        <div class="mt-6 flex flex-col items-center justify-center space-y-2">

            {{-- Teks Informasi --}}
            <div class="text-sm text-gray-600">
                Menampilkan <span class="font-medium">{{ $users->firstItem() }}</span>
                sampai <span class="font-medium">{{ $users->lastItem() }}</span>
                dari <span class="font-medium">{{ $users->total() }}</span> user
            </div>

            {{-- Navigasi Pagination --}}
            <nav class="inline-flex rounded-md shadow-sm bg-blue-50 px-4 py-3 space-x-1" role="navigation" aria-label="Pagination">
                {{-- Tombol Sebelumnya --}}
                @if ($users->onFirstPage())
                    <span class="px-3 py-2 text-sm text-gray-400 border border-blue-200 bg-white rounded-l-md cursor-not-allowed">←</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"
                       class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white rounded-l-md hover:bg-blue-100 transition">
                       ←
                    </a>
                @endif

                {{-- Tombol Halaman --}}
                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if ($page == $users->currentPage())
                        <span class="px-3 py-2 text-sm text-white bg-blue-600 border border-blue-600">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-2 text-sm text-blue-600 border border-blue-200 bg-white hover:bg-blue-100 transition">
                           {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Tombol Selanjutnya --}}
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"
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
