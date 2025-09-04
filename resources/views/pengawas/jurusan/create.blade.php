@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="w-full flex justify-center bg-gray-100 pt-6 pb-10 px-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 mt-2">
        <h2 class="text-2xl font-semibold text-center mb-6">Tambah Jurusan</h2>

        <form action="{{ route('pengawas.jurusan.store') }}" method="POST" class="space-y-4">
            @csrf

            @php
    // Semua jurusan yang mungkin
    $allJurusan = [
        'RPL', 'PS',
        'TKJ', 'MPLB',
        'TPM', 'TO',
        'KL', 'TL',
        'AKL', 'DKV'
    ];

    // Ambil daftar nama jurusan yang sudah ada di DB
    $existingJurusan = \App\Models\Jurusan::pluck('nama')->toArray();

    // Filter jurusan yang belum ada
    $availableJurusan = array_diff($allJurusan, $existingJurusan);
@endphp

<div>
    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Jurusan</label>
    <select name="nama" id="nama"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        <option value="">-- Pilih Jurusan --</option>
        @foreach($availableJurusan as $jurusanOption)
            <option value="{{ $jurusanOption }}" {{ old('nama') === $jurusanOption ? 'selected' : '' }}>
                {{ $jurusanOption }}
            </option>
        @endforeach
    </select>
    @error('nama')
        <small class="text-red-500">{{ $message }}</small>
    @enderror
</div>



            <div>
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                    Simpan
                </button>
            </div>

            <div class="mt-2 text-center">
                <a href="{{ route('pengawas.jurusan.index') }}"
                   class="text-blue-600 hover:underline hover:text-blue-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
