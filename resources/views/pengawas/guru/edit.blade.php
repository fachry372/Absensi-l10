@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="w-full flex justify-center bg-gray-100 pt-6 pb-10 px-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 mt-2">
        <h2 class="text-2xl font-semibold text-center mb-6">Edit Guru</h2>

        <form action="{{ route('pengawas.guru.update', $guru->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" id="nama"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                       value="{{ old('nama', $guru->nama) }}"
                       placeholder="Masukkan nama lengkap">
                @error('nama')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Field No HP --}}
            <div>
                <label for="no_hp" class="block text-sm font-medium text-gray-700">No HP (contoh: 6281234567890)</label>
                <input type="text" name="no_hp" id="no_hp"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                       value="{{ old('no_hp', $guru->no_hp) }}"
                       placeholder="Masukkan nomor HP ">
                @error('no_hp')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="jurusan_id" class="block text-sm font-medium text-gray-700">Jurusan</label>

                @if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
                    {{-- Hidden input untuk pengawas dengan jurusan tertentu --}}
                    <input type="hidden" name="jurusan_id" value="{{ auth()->user()->jurusan_id }}">
                    <input type="text"
                           value="{{ $jurusanList->firstWhere('id', auth()->user()->jurusan_id)?->nama ?? 'Tidak diketahui' }}"
                           class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
                @else
                    {{-- Dropdown normal untuk admin atau pengawas tanpa jurusan --}}
                    <select name="jurusan_id" id="jurusan_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusanList as $jurusan)
                            <option value="{{ $jurusan->id }}"
                                {{ old('jurusan_id', $guru->jurusan_id ?? '') == $jurusan->id ? 'selected' : '' }}>
                                {{ $jurusan->nama }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @error('jurusan_id')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                    Update
                </button>
            </div>
            <div class="mt-2 text-center">
                <a href="{{ route('pengawas.guru.index') }}"
                   class="text-blue-600 hover:underline hover:text-blue-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
