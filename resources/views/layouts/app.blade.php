<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sisensi - Sistem Absensi')</title>


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            overflow-x: hidden;
        }

        @media (min-width: 768px) {
            .sidebar-fixed {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: 16rem;
                z-index: 40;
            }

            .main-content {
                margin-left: 16rem;
            }
        }

        @media (max-width: 767px) {
            .sidebar-fixed {
                width: 100%;
                max-width: 80%;
            }

            .sidebar-fixed a {
                padding-top: 1rem;
                padding-bottom: 1rem;
                font-size: 1rem;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>

</head>
<body class="bg-gray-100 text-gray-900">

<div x-data="{ sidebarOpen: false }" class="md:flex min-h-screen">

    <aside
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
    class="fixed z-40 inset-y-0 left-0 w-64 bg-gray-800 text-white transform md:translate-x-0 transition-transform duration-300 ease-in-out md:relative md:flex md:flex-col md:w-64 sidebar-fixed"
    x-cloak
>
    <!-- Logo -->
    <div class="px-6 py-4 text-xl font-bold border-b border-gray-700 flex justify-between items-center">
        <h1>Sistem Absensi</h1>
        <button class="md:hidden text-white" @click="sidebarOpen = false">✕</button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-2 2m2-2H13" />
            </svg>
            Dashboard
        </a>

        @if(auth()->user()->role === 'pengawas')
        <a href="{{ route('pengawas.users.index') }}"
           class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('pengawas.users.*') ? 'bg-gray-700' : '' }}">
            <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                <path d="M16 11c1.66 0 3-1.34 3-3S17.66 5 16 5s-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 3-1.34 3-3S9.66 5 8 5S5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h8v-2H4.1c.44-.75 2.3-1.5 3.9-1.5s3.46.75 3.9 1.5H8v2h8v-2c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05c1.16.84 1.97 1.97 1.97 3.45V19h5v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
            </svg>
            Data Users
        </a>
        @endif

        @auth
            @if(in_array(auth()->user()->role, ['kelas', 'pengawas']))
            <a href="{{ auth()->user()->role === 'pengawas' ? route('pengawas.absensi.index') : route('kelas.absensi.index') }}"
               class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs(auth()->user()->role . '.absensi.*') ? 'bg-gray-700' : '' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7" />
                </svg>
                Data Absensi
            </a>
            @endif

            @if(auth()->user()->role === 'pengawas')
            <a href="{{ route('pengawas.guru.index') }}"
               class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('pengawas.guru.*') ? 'bg-gray-700' : '' }}">
                <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 5.5A3.5 3.5 0 0 1 15.5 9a3.5 3.5 0 0 1-3.5 3.5A3.5 3.5 0 0 1 8.5 9A3.5 3.5 0 0 1 12 5.5M5 8c.56 0 1.08.15 1.53.42c-.15 1.43.27 2.85 1.13 3.96C7.16 13.34 6.16 14 5 14a3 3 0 0 1-3-3a3 3 0 0 1 3-3m14 0a3 3 0 0 1 3 3a3 3 0 0 1-3 3c-1.16 0-2.16-.66-2.66-1.62a5.54 5.54 0 0 0 1.13-3.96c.45-.27.97-.42 1.53-.42M5.5 18.25c0-2.07 2.91-3.75 6.5-3.75s6.5 1.68 6.5 3.75V20h-13zM0 20v-1.5c0-1.39 1.89-2.56 4.45-2.9c-.59.68-.95 1.62-.95 2.65V20zm24 0h-3.5v-1.75c0-1.03-.36-1.97-.95-2.65c2.56.34 4.45 1.51 4.45 2.9z" />
                </svg>
                Data Guru
            </a>
            @endif

            @if(auth()->user()->role === 'pengawas' && auth()->user()->jurusan_id === null)
            <a href="{{ route('pengawas.jurusan.index') }}"
               class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('pengawas.jurusan.*') ? 'bg-gray-700' : '' }}">

                {{-- Icon daftar/list jurusan --}}
                <svg class="w-5 h-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <span>Data Jurusan</span>
            </a>
        @endif


        @endauth

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 16l4-4m0 0l-4-4m4 4H7" />
                <path d="M3 21V3" />
            </svg>
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>
</aside>


    {{-- Main Content --}}
    <div class="flex-1 flex flex-col w-full min-h-screen main-content">
        <!-- Mobile Header -->
        <header class="bg-white shadow px-6 py-4 sticky top-0 z-10 flex items-center md:hidden">
            <button @click="sidebarOpen = true" class="text-gray-800 focus:outline-none text-2xl">
                ☰
            </button>
            <div class="text-lg font-semibold ml-4 truncate">
                @yield('header')
            </div>
        </header>

        <!-- Desktop Header -->
        <header class="bg-white shadow px-6 py-4 sticky top-0 z-10 hidden md:block">
            @yield('header')
        </header>

        <main class="flex-1 p-6 overflow-y-auto bg-gray-100">

            @yield('content')
        </main>
    </div>
</div>

<!-- Alpine.js untuk toggle sidebar -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
