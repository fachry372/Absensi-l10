@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard Kelas: {{ $kelas }}
    </h2>
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 mt-6">

{{-- 🔷 Status Kelas & Jurusan --}}
@php
    $user = auth()->user();
    $jurusan = $user->jurusan?->nama;
@endphp

<div class="mb-4 px-4 py-3 rounded-lg shadow bg-blue-100 border border-blue-300 text-blue-800">
    <strong>Status Akses:</strong>
    <div class="mt-1">
        Anda sedang mengakses kelas <span class="font-semibold">{{ $kelas }}</span>
        @if ($jurusan)
            pada jurusan <span class="font-semibold">{{ $jurusan }}</span>.
        @else
            <span class="italic text-red-600"> (Jurusan belum diatur)</span>
        @endif
    </div>
</div>



    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow border">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Jumlah Guru (Jurusan Anda)</h3>
            <p class="text-3xl font-bold text-indigo-600">{{ $jumlahGuruTki }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow border">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Tidak Hadir Hari Ini</h3>
            <p class="text-3xl font-bold text-red-500">{{ $jumlahTidakHadir }}</p>
        </div>
    </div>

    {{-- Tabel Absensi Hari Ini --}}
    <div class="mt-8 bg-white p-6 rounded-lg shadow border">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Daftar Guru Tidak Hadir Hari Ini</h3>

        @if ($absensiHariIni->count())
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-700 border border-gray-300">
                    <thead class="bg-gray-100 border-b font-medium">
                        <tr>
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Nama Guru</th>
                            <th class="px-4 py-2">Keterangan</th>
                            <th class="px-4 py-2">Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absensiHariIni as $index => $absen)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $index + 1 }}</td>
                                <td class="px-4 py-2">{{ $absen->guru->nama ?? '-' }}</td>
                                <td class="px-4 py-2 capitalize">{{ $absen->keterangan }}</td>
                                <td class="px-4 py-2">{{ $absen->alasan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="mt-6 text-gray-600 italic">
                Tidak ada guru yang tidak hadir hari ini.
            </div>
        @endif
    </div>
</div>
@endsection
