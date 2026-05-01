<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 font-sans">

        <!-- SECTION 1: HERO HEADER (EMERALD GREEN THEME) -->
        <div
            class="bg-emerald-700 pt-10 pb-24 px-4 sm:px-6 lg:px-8 rounded-b-[3rem] shadow-xl relative overflow-hidden">

            <!-- Dekorasi Background -->
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-green-400 opacity-20 rounded-full blur-2xl">
            </div>

            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between relative z-10">
                <div class="text-white mb-4 md:mb-0">
                    <p class="text-emerald-100 font-semibold uppercase tracking-wider text-xs mb-1">Overview Sistem</p>
                    <h1 class="text-3xl md:text-4xl font-bold">
                        Halo, {{ auth()->user()->name }}
                    </h1>
                    <p class="text-emerald-50 mt-2 text-sm max-w-xl opacity-90">
                        @if(auth()->user()->role == 'admin')
                        Administrator Panel: Kelola inventaris, pantau stok, dan persetujuan peminjaman.
                        @else
                        Mahasiswa Panel: Cek ketersediaan alat dan ajukan peminjaman laboratorium.
                        @endif
                    </p>
                </div>

                <!-- Date Badge -->
                <div
                    class="hidden md:block bg-emerald-800 border border-emerald-600 rounded-lg px-4 py-2 text-center shadow-lg bg-opacity-50 backdrop-blur-sm">
                    <span class="block text-xs text-emerald-100 uppercase">Hari Ini</span>
                    <span class="block text-lg font-bold text-white">{{ date('d M Y') }}</span>
                </div>
            </div>
        </div>

        <!-- SECTION 2: STATISTIK CARDS (OVERLAPPING STYLE) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- CARD 1: TOTAL ASET -->
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 border-emerald-500 p-6 flex flex-col justify-between hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Aset</p>
                            <h3 class="text-4xl font-extrabold text-gray-900 mt-2">{{ $total_alat ?? 0 }}</h3>
                            <p class="text-gray-400 text-xs mt-1">Unit Alat Terdaftar</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg text-gray-800">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: KONDISI BAIK -->
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 border-gray-800 p-6 flex flex-col justify-between hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Kondisi Baik</p>
                            <h3 class="text-4xl font-extrabold text-emerald-600 mt-2">{{ $kondisi_baik ?? 0 }}</h3>
                            <p class="text-gray-400 text-xs mt-1">Siap Digunakan</p>
                        </div>
                        <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    @php
                    $persen = ($total_alat > 0) ? round($kondisi_baik / $total_alat * 100) : 0;
                    @endphp

                    <div class="mt-4 flex items-center">

                        <span class="ml-2 text-xs font-bold text-gray-600">{{ $persen }}%</span>
                    </div>
                </div>

                <!-- CARD 3: LOGIC SWITCH (ADMIN / MAHASISWA) -->
                @if(auth()->user()->role == 'admin')
                <!-- TAMPILAN ADMIN: USER DATA -->
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 border-black p-6 flex flex-col justify-between hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Pengguna</p>
                            <h3 class="text-4xl font-extrabold text-gray-900 mt-2">{{ $user_count ?? 0 }}</h3>
                            <p class="text-gray-400 text-xs mt-1">Akun Terdaftar</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg text-black">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
                @else
                <!-- TAMPILAN MAHASISWA: STATUS LAB (Logic Waktu) -->
                @php
                $now = \Carbon\Carbon::now('Asia/Jakarta');
                $jamBuka = \Carbon\Carbon::createFromTime(8, 0, 0, 'Asia/Jakarta');
                $jamTutup = \Carbon\Carbon::createFromTime(16, 0, 0, 'Asia/Jakarta');
                $isBuka = $now->isWeekday() && $now->between($jamBuka, $jamTutup);
                @endphp

                <div
                    class="bg-white rounded-xl shadow-md border-t-4 {{ $isBuka ? 'border-emerald-500' : 'border-gray-400' }} p-6 flex flex-col justify-between hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Status Lab</p>
                            <h3
                                class="text-3xl font-extrabold {{ $isBuka ? 'text-emerald-600' : 'text-gray-400' }} mt-2">
                                {{ $isBuka ? 'BUKA' : 'TUTUP' }}
                            </h3>
                            <p class="text-gray-400 text-xs mt-1">
                                {{ $isBuka ? 'Sampai 16:00 WIB' : 'Buka kembali jam 08:00' }}</p>
                        </div>
                        <div
                            class="p-3 rounded-lg {{ $isBuka ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-400' }}">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    @if($isBuka)
                    <div
                        class="mt-2 inline-flex items-center px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-bold w-max">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span> Available
                    </div>
                    @endif
                </div>
                @endif

            </div>
        </div>

        <!-- SECTION 3: MENU APLIKASI -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pb-12">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800 border-l-4 border-emerald-500 pl-3">Menu Aplikasi</h3>
                <span class="text-xs text-gray-400 uppercase tracking-wide">Quick Access</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- MENU 1: DAFTAR INVENTARIS -->
                <a href="{{ route('items.index') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all duration-300 flex items-center cursor-pointer">
                    <div
                        class="h-12 w-12 rounded-full bg-emerald-600 flex items-center justify-center text-white group-hover:bg-emerald-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-900 font-bold group-hover:text-emerald-600 transition-colors">Daftar
                            Inventaris</h4>
                        <p class="text-xs text-gray-500 mt-1">Lihat stok & detail alat</p>
                    </div>
                    <div class="ml-auto text-gray-300 group-hover:text-emerald-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </div>
                </a>

                @if(auth()->user()->role == 'admin')
                <!-- ADMIN: LAPORAN -->
                <a href="{{ route('items.laporan') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all duration-300 flex items-center cursor-pointer">
                    <div
                        class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-900 font-bold group-hover:text-emerald-600 transition-colors">Cetak Laporan
                        </h4>
                        <p class="text-xs text-gray-500 mt-1">Export data ke PDF</p>
                    </div>
                </a>

                <!-- ADMIN: APPROVAL -->
                <a href="{{ route('admin.peminjaman') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all duration-300 flex items-center cursor-pointer relative overflow-hidden">
                    @if(isset($pending_count) && $pending_count > 0)
                    <div
                        class="absolute top-0 right-0 bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-bl-lg shadow-sm">
                        <span class="text-white">{{ $pending_count }}</span> BARU
                    </div>
                    @endif

                    <div
                        class="h-12 w-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-900 font-bold group-hover:text-emerald-600 transition-colors">Approval
                            Peminjaman</h4>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ (isset($pending_count) && $pending_count > 0) ? 'Butuh konfirmasi segera' : 'Tidak ada request baru' }}
                        </p>
                    </div>
                </a>

                @else
                <!-- MAHASISWA: RIWAYAT -->
                <a href="{{ route('peminjaman.index') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all duration-300 flex items-center cursor-pointer">
                    <div
                        class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-900 font-bold group-hover:text-emerald-600 transition-colors">Riwayat
                            Peminjaman</h4>
                        <p class="text-xs text-gray-500 mt-1">Cek status pengajuan alat</p>
                    </div>
                    <div class="ml-auto text-gray-300 group-hover:text-emerald-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </div>
                </a>
                @endif
            </div>

        </div>

        <!-- FOOTER SIMPLE -->
        <div class="text-center pb-8 text-gray-400 text-xs">
            &copy; {{ date('Y') }} Sistem Inventaris Lab. All rights reserved.
        </div>
    </div>
</x-app-layout>