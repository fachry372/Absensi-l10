@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard Kelas: {{ auth()->user()->kelas }}
    </h2>
@endsection

@section('content')
<div class="max-w-xl mx-auto mt-6 px-4">
    @if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-xl font-semibold text-gray-800 mb-6 text-center">Form Absensi Guru</h1>

        <form method="POST" action="{{ route('kelas.absensi.store') }}">
            @csrf

            {{-- Tanggal --}}
            <div class="mb-4">
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="{{ old('tanggal') }}" required>
                @error('tanggal')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

          {{-- Nama Guru (searchable select with Tom Select) --}}
<div class="mb-4">
    <label for="guru_id" class="block text-sm font-medium text-gray-700 mb-1">Nama Guru</label>
    <select name="guru_id" id="guru_id"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        <option value="">-- Pilih Guru --</option>
        @foreach ($daftarGuru as $guru)
            <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                {{ $guru->nama }}
            </option>
        @endforeach
    </select>
    @error('guru_id')
        <small class="text-red-600">{{ $message }}</small>
    @enderror
</div>


            {{-- Keterangan --}}
            <div class="mb-4">
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <select name="keterangan" id="keterangan"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="toggleAlasan(this.value)" required>
                    <option value="">-- Pilih --</option>

                    <option value="izin" {{ old('keterangan') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ old('keterangan') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alfa"  {{ old('keterangan') == 'alfa' ? 'selected' : '' }}>Alfa</option>
                </select>
                @error('keterangan')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Alasan (hanya jika izin) --}}
            <div class="mb-4 {{ old('keterangan') == 'izin' ? '' : 'hidden' }}" id="alasan-field">
                <label for="alasan" class="block text-sm font-medium text-gray-700 mb-1">Alasan</label>
                <textarea name="alasan" id="alasan"
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alasan') }}</textarea>
                @error('alasan')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Submit --}}
            <div class="text-right">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript --}}
<script>
    function toggleAlasan(value) {
        const alasanField = document.getElementById('alasan-field');
        if (value === 'izin') {
            alasanField.classList.remove('hidden');
        } else {
            alasanField.classList.add('hidden');
        }
    }
</script>
@endsection
<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">

<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
      new TomSelect('#guru_id', {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        },
        placeholder: 'Ketik atau pilih nama guru...'
    });
</script>
