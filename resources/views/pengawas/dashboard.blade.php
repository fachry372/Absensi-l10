@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="max-w-6xl mx-auto mt-6 px-4">

    {{-- 🔷 Status Jurusan --}}
    @php
        $user = auth()->user();
        $namaJurusan = $user->jurusan?->nama;
    @endphp

    @if ($user->role === 'pengawas')
        <div class="mb-4 px-4 py-3 rounded-lg shadow bg-blue-100 border border-blue-300 text-blue-800">
            <strong>Status Akses:</strong>
            @if ($namaJurusan)
                Anda sedang mengakses data khusus untuk jurusan <span class="font-semibold">{{ $namaJurusan }}</span>.
            @else
                Anda memiliki akses penuh ke <span class="font-semibold">semua jurusan</span>.
            @endif
        </div>
    @endif

    {{-- 📊 Statistik Kartu --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h3 class="text-sm text-gray-500">Jumlah Guru</h3>
            <p class="text-3xl font-bold text-blue-700">{{ $jumlahGuru }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h3 class="text-sm text-gray-500">Jumlah Kelas</h3>
            <p class="text-3xl font-bold text-indigo-600">{{ $jumlahKelas }}</p>
        </div>

        @if ($user->role === 'pengawas' && is_null($user->jurusan_id))
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <h3 class="text-sm text-gray-500">Jumlah Jurusan</h3>
                <p class="text-3xl font-bold text-purple-600">{{ $jumlahJurusan }}</p>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h3 class="text-sm text-gray-500">Total Data Absensi</h3>
            <p class="text-3xl font-bold text-green-600">{{ $totalAbsensi }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h3 class="text-sm text-gray-500">Tidak Hadir Hari Ini</h3>
            <p class="text-3xl font-bold text-red-600">{{ $jumlahTidakHadirHariIni }}</p>
        </div>
    </div>


    {{-- 📝 Tabel Ringkasan Absensi Hari Ini --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">
            Ringkasan Ketidakhadiran Hari Ini ({{ \Carbon\Carbon::now()->format('d M Y') }})
        </h3>

        @if ($tidakHadirHariIni->isEmpty())
            <p class="text-gray-500">Tidak ada guru yang tidak hadir hari ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 text-sm">
                    <thead class="bg-gray-100 text-gray-700 text-center">
                        <tr>
                            <th class="border px-4 py-2">Nama Guru</th>
                            <th class="border px-4 py-2">Kelas</th>
                            <th class="border px-4 py-2">Keterangan</th>
                            <th class="border px-4 py-2">Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tidakHadirHariIni as $absen)
                            <tr>
                                <td class="border px-4 py-2">{{ $absen->guru->nama ?? '-' }}</td>
                                <td class="border px-4 py-2">{{ $absen->kelas->kelas ?? '-' }}</td>
                                <td class="border px-4 py-2 capitalize">{{ $absen->keterangan }}</td>
                                <td class="border px-4 py-2">{{ $absen->alasan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
