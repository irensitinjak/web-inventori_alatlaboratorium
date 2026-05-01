<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 font-sans">
        <!-- HERO SECTION USER -->
        <div
            class="bg-emerald-700 pt-10 pb-24 px-4 sm:px-6 lg:px-8 rounded-b-[3rem] shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-green-400 opacity-20 rounded-full blur-2xl">
            </div>

            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between relative z-10">
                <div class="text-white mb-4 md:mb-0">
                    <p class="text-emerald-100 font-semibold uppercase tracking-wider text-xs mb-1">Student Area</p>
                    <h1 class="text-3xl md:text-4xl font-bold">Halo, {{ auth()->user()->name }}</h1>
                    <p class="text-emerald-50 mt-2 text-sm max-w-xl opacity-90">Selamat datang di Sistem Inventaris
                        Laboratorium.</p>
                </div>
            </div>
        </div>

        <!-- STATISTIK USER -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Aset -->
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 border-emerald-500 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Aset Lab</p>
                        <h3 class="text-4xl font-extrabold text-gray-900 mt-2">{{ $total_alat }}</h3>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg text-gray-800 w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>

                <!-- Status Lab Otomatis -->
                @php
                $now = \Carbon\Carbon::now('Asia/Jakarta');
                $jamBuka = \Carbon\Carbon::createFromTime(8, 0, 0, 'Asia/Jakarta');
                $jamTutup = \Carbon\Carbon::createFromTime(16, 0, 0, 'Asia/Jakarta');
                $isBuka = $now->isWeekday() && $now->between($jamBuka, $jamTutup);
                @endphp
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 {{ $isBuka ? 'border-emerald-500' : 'border-red-500' }} p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Status Lab</p>
                        <h3 class="text-3xl font-extrabold {{ $isBuka ? 'text-emerald-600' : 'text-red-500' }} mt-2">
                            {{ $isBuka ? 'BUKA' : 'TUTUP' }}
                        </h3>
                        <p class="text-gray-400 text-xs mt-1">
                            {{ $isBuka ? 'Sampai 16:00 WIB' : 'Buka kembali jam 08:00' }}</p>
                    </div>
                    <div
                        class="p-3 rounded-lg {{ $isBuka ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Info Kontak -->
                <div class="bg-white rounded-xl shadow-md border-t-4 border-gray-400 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Kontak Darurat</p>
                        <h3 class="text-xl font-bold text-gray-800 mt-2"> pangalo</h3>
                        <p class="text-gray-400 text-xs mt-1">Teknisi Laboratorium</p>
                        <p class="text-gray-400 text-xs mt-1">082276459715</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg text-gray-600 w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- MENU USER -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pb-12">
            <h3 class="text-lg font-bold text-gray-800 border-l-4 border-emerald-500 pl-3 mb-6">Menu Aplikasi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <a href="{{ route('items.index') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all flex items-center">
                    <div
                        class="h-12 w-12 rounded-full bg-emerald-600 text-white flex items-center justify-center group-hover:bg-emerald-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 group-hover:text-emerald-600">Daftar Inventaris</h4>
                        <p class="text-xs text-gray-500">Lihat & Pinjam Alat</p>
                    </div>
                </a>

                <a href="{{ route('peminjaman.index') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all flex items-center">
                    <div
                        class="h-12 w-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 group-hover:text-emerald-600">Riwayat Peminjaman</h4>
                        <p class="text-xs text-gray-500">Cek Status Pengajuan</p>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>