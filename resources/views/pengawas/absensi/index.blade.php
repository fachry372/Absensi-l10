@extends('layouts.app')

@section('header')
    <h1 class="text-xl font-bold">
        @if ($jurusan === null && is_null(auth()->user()->jurusan_id))
            Pilih Jurusan
        @else
            Pilih Kelas pada jurusan :  {{ $jurusan->nama ?? 'Tidak Diketahui' }}
        @endif
    </h1>
@endsection

@section('content')


{{-- ============================= --}}
{{-- TOMBOL LIHAT SEMUA ABSENSI JIKA PENGAWAS PUNYA JURUSAN --}}
{{-- ============================= --}}
@if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id && $jurusan !== null)

   {{-- Informasi Export Absensi --}}
   <div class="mb-2 text-sm text-gray-700 italic">
    Jika ingin export absensi, klik tombol <strong> Lihat Semua Absensi Kelas di Jurusan Saya</strong> di bawah ini.
</div>

    <div class="mb-4">
        <a href="{{ route('pengawas.absensi.semua', ['jurusan_id' => auth()->user()->jurusan_id]) }}"
            class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
            Lihat Semua Absensi Kelas di Jurusan Saya
        </a>
    </div>
@endif


    {{-- ============================= --}}
    {{-- PILIH JURUSAN + FILTER SEARCH --}}
    {{-- ============================= --}}
    @if ($jurusan === null && is_null(auth()->user()->jurusan_id))

   {{-- Informasi Export Absensi --}}
   <div class="mb-2 text-sm text-gray-700 italic">
    Jika ingin export absensi, klik tombol <strong>Lihat Semua Absensi</strong> di bawah ini.
</div>

        {{-- Tombol Lihat Semua Absensi --}}
        <div class="mb-4">
            <a href="{{ route('pengawas.absensi.semua') }}"
                class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Lihat Semua Absensi
            </a>
        </div>

        {{-- Form Search Jurusan --}}
        <div class="mb-4 w-full max-w-xs">
            <form method="GET" action="{{ route('pengawas.absensi.index') }}" class="flex items-center gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari jurusan..."
                    class="flex-grow border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    Cari
                </button>
            </form>
        </div>

        {{-- Hasil pencarian (opsional) --}}
        @if(request('search'))
            <div class="mb-4 text-sm text-gray-500">
                Menampilkan hasil untuk: <strong>{{ request('search') }}</strong>
            </div>
        @endif

        {{-- Daftar Jurusan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($jurusanList as $j)
                <a href="{{ route('pengawas.absensi.index', ['jurusan_id' => $j->id]) }}"
                    class="p-4 bg-white shadow rounded hover:bg-blue-50 block">
                    <div class="font-semibold text-lg">{{ $j->nama }}</div>
                    <div class="text-sm text-gray-600">Lihat kelas dari jurusan ini</div>
                </a>
            @empty
                <div class="col-span-full text-center text-gray-500">
                    Tidak ada jurusan tersedia.
                </div>
            @endforelse
        </div>

    {{-- ============================= --}}
    {{-- DAFTAR KELAS UNTUK JURUSAN --}}
    {{-- ============================= --}}
    @elseif ($jurusan !== null)

        {{-- Tombol Kembali ke Pilih Jurusan --}}
        @if (is_null(auth()->user()->jurusan_id))
            <div class="mb-4">
                <a href="{{ route('pengawas.absensi.index') }}"
                    class="inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                    ← Kembali ke Pilih Jurusan
                </a>
            </div>
        @endif

        {{-- Form Search Kelas --}}
        <div class="mb-4 w-full max-w-xs">
            <form method="GET" action="{{ route('pengawas.absensi.index') }}" class="flex items-center gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kelas..."
                    class="flex-grow border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <input type="hidden" name="jurusan_id" value="{{ $jurusan->id }}" />

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    Cari
                </button>
            </form>
        </div>



        {{-- Hasil pencarian (opsional) --}}
        @if(request('search'))
            <div class="mb-4 text-sm text-gray-500">
                Menampilkan hasil untuk: <strong>{{ request('search') }}</strong>
            </div>
        @endif



        {{-- Jika tidak ada kelas --}}
        @if ($kelas->isEmpty())
            <div class="text-gray-500 text-center mt-6">
                Tidak ada kelas ditemukan untuk jurusan ini.
            </div>
        @else

        @if (auth()->user()->role === 'pengawas')
        <div class="mb-4 p-3 bg-yellow-100 border border-yellow-300 rounded text-yellow-700 text-sm">
            Anda hanya dapat melihat data yang diunggah oleh kelas tersebut dan tidak dapat melakukan input data absensi di halaman ini.<br>
            Untuk menginput minggu dan jumlah pertemuan, silakan gunakan tombol
            <strong>"Lihat Semua Absensi Kelas di Jurusan Saya"</strong> yang ada di atas.
        </div>
    @endif


            {{-- Tampilkan kelas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
                @foreach ($kelas as $k)
                    <a href="{{ route('pengawas.absensi.show', $k->id) }}"
                        class="p-4 bg-white shadow rounded hover:bg-blue-50 block">
                        <div class="font-semibold text-lg">{{ $k->name ?? 'Nama Tidak Ditemukan' }}</div>
                        <div class="text-sm text-gray-600">{{ $k->email }}</div>
                    </a>
                @endforeach
            </div>
        @endif

    @endif

@endsection
