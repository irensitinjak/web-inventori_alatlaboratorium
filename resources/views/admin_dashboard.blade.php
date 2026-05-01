<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Administrator') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 font-sans">
        <!-- HERO SECTION ADMIN -->
        <div class="bg-gray-900 pt-10 pb-24 px-4 sm:px-6 lg:px-8 rounded-b-[3rem] shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-emerald-500 opacity-10 rounded-full blur-3xl">
            </div>

            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between relative z-10">
                <div class="text-white mb-4 md:mb-0">
                    <p class="text-emerald-400 font-semibold uppercase tracking-wider text-xs mb-1">Admin Panel</p>
                    <h1 class="text-3xl md:text-4xl font-bold">Halo, {{ auth()->user()->name }}</h1>
                    <p class="text-gray-400 mt-2 text-sm max-w-xl">Anda memiliki akses penuh untuk mengelola inventaris
                        dan persetujuan.</p>
                </div>
            </div>
        </div>

        <!-- STATISTIK ADMIN -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Aset -->
                <div
                    class="bg-white rounded-xl shadow-md border-t-4 border-emerald-500 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Aset</p>
                        <h3 class="text-4xl font-extrabold text-gray-900 mt-2">{{ $total_alat }}</h3>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg text-gray-800 w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>

                <!-- Kondisi Baik -->
                <div class="bg-white rounded-xl shadow-md border-t-4 border-gray-800 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Kondisi Baik</p>
                        <h3 class="text-4xl font-extrabold text-emerald-600 mt-2">{{ $kondisi_baik }}</h3>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600 w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Total User (Khusus Admin) -->
                <div class="bg-white rounded-xl shadow-md border-t-4 border-black p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wide">Total Pengguna</p>
                        <h3 class="text-4xl font-extrabold text-gray-900 mt-2">{{ $user_count }}</h3>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg text-black w-max self-end">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- MENU ADMIN -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pb-12">
            <h3 class="text-lg font-bold text-gray-800 border-l-4 border-emerald-500 pl-3 mb-6">Menu Administrator</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('items.index') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all flex items-center">
                    <div
                        class="h-12 w-12 rounded-full bg-gray-900 text-white flex items-center justify-center group-hover:bg-emerald-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 group-hover:text-emerald-600">Kelola Inventaris</h4>
                        <p class="text-xs text-gray-500">Edit, Tambah, Hapus Alat</p>
                    </div>
                </a>

                <a href="{{ route('items.laporan') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all flex items-center">
                    <div
                        class="h-12 w-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 group-hover:text-emerald-600">Cetak Laporan</h4>
                        <p class="text-xs text-gray-500">Download PDF Data</p>
                    </div>
                </a>

                <a href="{{ route('admin.peminjaman') }}"
                    class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg hover:border-emerald-500 transition-all flex items-center relative overflow-hidden">
                    @if(isset($pending_count) && $pending_count > 0)
                    <div
                        class="absolute top-0 right-0 bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-bl-lg">
                        {{ $pending_count }} BARU</div>
                    @endif
                    <div
                        class="h-12 w-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 group-hover:text-emerald-600">Approval</h4>
                        <p class="text-xs text-gray-500">Persetujuan Peminjaman</p>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>