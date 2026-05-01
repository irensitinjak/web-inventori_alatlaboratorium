<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LabInventory') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900">
    <!-- Wrapper Flexbox agar footer selalu di bawah -->
    <div class="min-h-screen bg-gray-50 flex flex-col justify-between relative">

        <!-- BAGIAN 1: KONTEN UTAMA -->
        <div class="z-10 relative">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
            <header class="bg-white shadow relative z-20">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- BAGIAN 2: FOOTER MODERN (TIDAK MEMBOSANKAN) -->
        <footer class="relative bg-gray-900 text-white mt-auto overflow-hidden">

            <!-- Dekorasi: Garis Gradient di Atas -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 via-teal-500 to-emerald-600">
            </div>

            <!-- Dekorasi: Background Glow (Bola Cahaya) -->
            <div
                class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10 pointer-events-none animate-pulse">
            </div>
            <div
                class="absolute -bottom-24 -left-24 w-72 h-72 bg-teal-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10 pointer-events-none">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">

                    <!-- KOLOM 1: BRANDING -->
                    <div class="col-span-1 lg:col-span-1">
                        <div class="flex items-center gap-2 mb-4">
                            <div
                                class="bg-gradient-to-br from-emerald-400 to-teal-600 text-white p-2 rounded-lg shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-bold text-2xl tracking-tight">
                                Lab<span
                                    class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-300">Inventory</span>
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            Platform manajemen aset laboratorium modern. Kelola peminjaman alat, pantau stok, dan
                            pelaporan dalam satu sistem terintegrasi.
                        </p>
                        <!-- Social Icons (Visual Only) -->
                        <div class="flex space-x-4">
                            <a href="#"
                                class="text-gray-400 hover:text-emerald-400 transition-colors transform hover:-translate-y-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="text-gray-400 hover:text-emerald-400 transition-colors transform hover:-translate-y-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- KOLOM 2: QUICK LINKS -->
                    <div>
                        <h3 class="text-sm font-semibold text-emerald-300 uppercase tracking-wider mb-4">Navigasi</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="{{ route('dashboard') }}"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('items.index') }}"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    Daftar Inventaris
                                </a>
                            </li>
                            @if(auth()->user()->role == 'mahasiswa')
                            <li>
                                <a href="{{ route('peminjaman.index') }}"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    Riwayat Saya
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <!-- KOLOM 3: BANTUAN -->
                    <div>
                        <h3 class="text-sm font-semibold text-emerald-300 uppercase tracking-wider mb-4">Bantuan</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="#"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    Panduan Peminjaman
                                </a>
                            </li>
                            <li>
                                <a href="#"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    Lapor Kerusakan
                                </a>
                            </li>
                            <li>
                                <a href="#"
                                    class="text-gray-400 hover:text-white hover:pl-2 transition-all duration-300 flex items-center group">
                                    <span
                                        class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    FAQ
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- KOLOM 4: INFO KONTAK -->
                    <div>
                        <h3 class="text-sm font-semibold text-emerald-300 uppercase tracking-wider mb-4">Hubungi Kami
                        </h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-500 mr-3 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="text-gray-400 text-sm">Gedung 8, Bioteknologi, Kampus
                                    IT Del.</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-gray-400 text-sm">admin@damai.ac.id</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-gray-400 text-sm">Senin - Jumat (08:00 - 16:00)</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- COPYRIGHT & BOTTOM BAR -->
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-500 text-sm text-center md:text-left">
                        &copy; {{ date('Y') }} <span class="text-white font-medium">LabInventory</span>. All Rights
                        Reserved.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0 text-gray-500 text-sm">
                        <a href="#" class="hover:text-emerald-400 transition">Privacy Policy</a>
                        <a href="#" class="hover:text-emerald-400 transition">Terms of Service</a>
                        <span class="text-gray-700">|</span>
                        <span class="text-emerald-500 font-mono">2025</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>