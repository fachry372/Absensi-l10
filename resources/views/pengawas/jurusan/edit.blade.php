@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="w-full flex justify-center bg-gray-100 pt-6 pb-10 px-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 mt-2">
        <h2 class="text-2xl font-semibold text-center mb-6">Edit Jurusan</h2>

        <form action="{{ route('pengawas.jurusan.update', $jurusan->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Jurusan</label>
                <select name="nama" id="nama"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach([
                        'RPL', 'PS',
                        'TKJ', 'MPLB',
                        'TPM', 'TO',
                        'KL', 'TL',
                        'AKL', 'DKV'
                    ] as $jurusanOption)
                        @if(!\App\Models\Jurusan::where('nama', $jurusanOption)->exists() || old('nama', $jurusan->nama) === $jurusanOption)
                            <option value="{{ $jurusanOption }}" {{ old('nama', $jurusan->nama) === $jurusanOption ? 'selected' : '' }}>
                                {{ $jurusanOption }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('nama')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                    Perbarui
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
