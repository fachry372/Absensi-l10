<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sisensi Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Figtree -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100 text-gray-800">

    <div class="w-full max-w-sm md:max-w-md bg-white border border-gray-200 shadow-lg rounded-2xl px-6 py-8 md:px-8 md:py-10">

        <!-- Logo + Judul -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah" class="mx-auto h-14 w-14 md:h-16 md:w-16 mb-3">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Sisensi Login</h1>
            <p class="text-sm md:text-base text-gray-500">Sistem Absensi Guru - SMKN 1 Subang</p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 font-medium">
                {{ session('status') }}
            </div>
        @endif

        {{-- Error Login --}}
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

          {{-- Login (Email atau Username) --}}
<div>
    <label for="login" class="block text-sm text-gray-700 mb-1">Email atau Username</label>
    <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus
        class="w-full px-3 py-2 bg-gray-50 text-gray-800 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none transition">
</div>


            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm text-gray-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3 py-2 bg-gray-50 text-gray-800 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none transition">
            </div>

         {{-- <!-- Remember Me -->
         <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div> --}}

            {{-- Tombol Login --}}
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm md:text-base px-4 py-2 rounded-md transition">
                    Login
                </button>
            </div>
        </form>
    </div>

</body>
</html>
