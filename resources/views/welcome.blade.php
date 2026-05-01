<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventori Lab - Sistem Manajemen Alat</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Scripts (Load Tailwind dari Vite bawaan Laravel) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50 text-gray-900 font-sans">

    <!-- 1. NAVBAR (Transparan & Minimalis) -->
    <nav class="w-full py-6 px-6 md:px-12 flex justify-between items-center max-w-7xl mx-auto">
        <!-- Logo Text -->
        <img src="{{ asset('c:\Users\irens\OneDrive\Pictures\logo del.png') }}" alt="Logo InventoriLab"
            class="w-10 h-10 rounded-lg object-cover">

        <!-- Menu Kanan (Login/Register/Dashboard) -->
        <div class="flex items-center gap-4">
            @if (Route::has('login'))
            @auth
            @else
            <!-- Jika Belum Login -->
            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-green-600 transition">
                Masuk
            </a>
            <a href="{{ route('register') }}"
                class="px-5 py-2 bg-green-600 text-white font-semibold rounded-full hover:bg-green-700 transition shadow-md shadow-green-200">
                Daftar
            </a>
            @endauth
            @endif
        </div>
    </nav>

    <!-- 2. HERO SECTION (Tengah Halaman) -->
    <div class="max-w-7xl mx-auto px-6 md:px-12 pt-20 pb-32 flex flex-col items-center text-center">

        <!-- Badge Kecil -->
        <div
            class="inline-flex items-center px-3 py-1 rounded-full border border-green-200 bg-green-50 text-green-600 text-sm font-medium mb-6">
            Sistem Manajemen Laboratorium Terpadu
        </div>

        <!-- Judul Besar -->
        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6 leading-tight">
            Kelola Aset Laboratorium <br>
            Menjadi Lebih <span class="text-green-600">Mudah</span>
        </h1>

        <!-- Deskripsi -->
        <p class="text-lg text-gray-500 max-w-2xl mb-10 leading-relaxed">
            FAKULTAS BIOTEKNOLOGI
        </p>

        <!-- Tombol CTA -->
        <div class="flex flex-col sm:flex-row gap-4">
            @auth
            <a href="{{ url('/dashboard') }}"
                class="px-8 py-3 bg-black text-white font-bold rounded-lg hover:bg-gray-800 transition flex items-center justify-center gap-2 shadow-lg">
                Buka Dashboard
            </a>
            @else
            <a href="{{ route('login') }}"
                class="px-8 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition flex items-center justify-center gap-2 shadow-lg shadow-green-200">
                Mulai Sekarang
            </a>
            <a href="#fitur"
                class="px-8 py-3 bg-white text-gray-700 border border-gray-300 font-bold rounded-lg hover:bg-gray-50 transition flex items-center justify-center">
                Pelajari Fitur
            </a>
            @endauth
        </div>
    </div>

    <!-- 3. FITUR SECTION (Grid 3 Kolom) -->
    <div id="fitur" class="bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Fitur 1 -->
                <div class="group p-6 rounded-2xl bg-gray-50 hover:bg-green-50 transition duration-300">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition">
                        📊
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Manajemen Data</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Catat barang masuk, kondisi alat, dan jumlah stok dengan sistem CRUD yang cepat dan responsif.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="group p-6 rounded-2xl bg-gray-50 hover:bg-green-50 transition duration-300">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition">
                        ⚡
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Akses Cepat</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Dashboard interaktif memudahkan Anda melihat ringkasan status alat dan pengguna secara
                        real-time.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="group p-6 rounded-2xl bg-gray-50 hover:bg-green-50 transition duration-300">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition">
                        🖨️
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Laporan Otomatis</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Butuh laporan fisik? Cetak data inventaris ke dalam format PDF siap print hanya dengan satu
                        klik.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- 4. FOOTER SIMPLE -->
    <footer class="bg-black py-10 text-center">
        <p class="text-gray-400 text-sm">
            &copy; {{ date('Y') }} InventoriLab. Dibuat dengan Laravel & Tailwind CSS.
        </p>
    </footer>

</body>

</html>