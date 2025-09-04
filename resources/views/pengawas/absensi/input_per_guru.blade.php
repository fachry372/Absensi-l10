@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-center text-gray-900 leading-tight">
        Input Jumlah Minggu & Pertemuan <br> {{ $guru->nama }}
    </h2>
@endsection

@section('content')
<div class="max-w-xl mx-auto mt-8 px-4">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        {{-- Header Card --}}
        <div class="bg-blue-600 text-white px-6 py-4 text-center text-lg font-semibold">
            Form Input Minggu & Pertemuan
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('pengawas.absensi.storeJumlah', $guru->id) }}" class="px-6 py-6">
            @csrf

            {{-- Hidden Redirect --}}
            <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? '' }}">

            {{-- Jumlah Minggu --}}
            <div class="mb-4">
                <label for="jml_minggu" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Minggu</label>
                <input type="number" name="jml_minggu" id="jml_minggu"
                    value="{{ old('jml_minggu', $jumlahPertemuan?->jml_minggu) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 4">
                @error('jml_minggu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jumlah Pertemuan --}}
            <div class="mb-4">
                <label for="jml_pertemuan_per_minggu" class="block text-sm font-medium text-gray-700 mb-1">
                    Jumlah Pertemuan per Minggu
                </label>
                <input type="number" name="jml_pertemuan_per_minggu" id="jml_pertemuan_per_minggu"
                    value="{{ old('jml_pertemuan_per_minggu', $jumlahPertemuan?->jml_pertemuan_per_minggu) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 2">
                @error('jml_pertemuan_per_minggu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-center mt-6 space-x-4">
                @php
                    $backUrl = ($redirectTo ?? '') === 'showAll'
                        ? route('pengawas.absensi.semua')
                        : route('pengawas.absensi.show', $latestAbsensi?->kelas_id ?? 0); // fallback if null
                @endphp

                <a href="{{ $backUrl }}"
                   class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 text-sm">
                    Kembali
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
