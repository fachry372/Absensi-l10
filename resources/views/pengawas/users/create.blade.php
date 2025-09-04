@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard : {{ auth()->user()->name }}
    </h2>
@endsection

@section('content')
<div class="w-full flex justify-center bg-gray-100 pt-6 pb-10 px-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 mt-2">
        <h2 class="text-2xl font-semibold text-center mb-6">Tambah User</h2>

        {{-- Tampilkan error validasi jika ada --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 border border-red-300">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pengawas.users.store') }}" class="space-y-4">
            @csrf

            {{-- Nama --}}
<div>
    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
    <input type="text" name="name" id="name"
           value="{{ old('name') }}"
           placeholder="Masukkan nama lengkap"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
    @error('name')
        <small class="text-red-500">{{ $message }}</small>
    @enderror
</div>

{{-- Email --}}
<div>
    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
    <input type="email" name="email" id="email"
           value="{{ old('email') }}"
           placeholder="Masukkan alamat email valid"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
    @error('email')
        <small class="text-red-500">{{ $message }}</small>
    @enderror
</div>


            <div>
                <label for="jurusan_id" class="block text-sm font-medium text-gray-700">Jurusan</label>

                @if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
                    {{-- Pengawas dengan jurusan → tidak bisa ubah --}}
                    <input type="hidden" name="jurusan_id" value="{{ auth()->user()->jurusan_id }}">
                    <input type="text" value="{{ $jurusanList->firstWhere('id', auth()->user()->jurusan_id)?->nama ?? 'Tidak diketahui' }}"
                           class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
                @else
                    {{-- Untuk admin dan pengawas tanpa jurusan (jurusan_id = null) --}}
                    <select name="jurusan_id" id="jurusan_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusanList as $jurusan)
                            <option value="{{ $jurusan->id }}"
                                {{ old('jurusan_id', $user->jurusan_id ?? '') == $jurusan->id ? 'selected' : '' }}>
                                {{ $jurusan->nama }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @error('jurusan_id')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>



           {{-- Role --}}
<div>
    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>

    @if (auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id)
        {{-- Pengawas dengan jurusan → tidak bisa ubah role --}}
        <input type="hidden" name="role" value="{{ old('role', 'kelas') }}">
        <input type="text"
               value="{{ ucfirst(old('role', 'kelas')) }}"
               class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" disabled>
    @else
        <select name="role" id="role"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            <option value="">-- Pilih Role --</option>
            <option value="kelas" {{ old('role') == 'kelas' ? 'selected' : '' }}>Kelas</option>
            <option value="pengawas" {{ old('role') == 'pengawas' ? 'selected' : '' }}>Pengawas</option>
        </select>
    @endif

    @error('role')
        <small class="text-red-500">{{ $message }}</small>
    @enderror
</div>
           {{-- Password --}}
<div>
    <label for="password" class="block text-sm font-medium text-gray-700">
        Password (minimal 6 karakter)
    </label>
    <input
        type="password"
        name="password"
        id="password"
        required
        minlength="6"
        placeholder="Masukkan password minimal 6 karakter"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
    >
    @error('password')
        <small class="text-red-500">{{ $message }}</small>
    @enderror
</div>

{{-- Konfirmasi Password --}}
<div class="mt-4">
    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
        Konfirmasi Password
    </label>
    <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
        required
        placeholder="Ketik ulang password"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
    >
</div>


            {{-- Tombol --}}
            <div>
                <button type="submit"
                        class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                    Simpan
                </button>
                <a href="{{ route('pengawas.users.index') }}"
                   class="mt-2 inline-block text-center w-full text-sm text-gray-600 hover:underline">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
