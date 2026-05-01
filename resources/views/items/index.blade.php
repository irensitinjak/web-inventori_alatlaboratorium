<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Inventaris Laboratorium') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ALERT SUKSES -->
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show"
                class="mb-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-sm relative transition"
                role="alert">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-emerald-700 hover:text-emerald-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-6 bg-white border-b border-gray-200">

                    <!-- TOOLBAR: PENCARIAN & TOMBOL -->
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">

                        <!-- 1. Form Pencarian -->
                        <form action="{{ route('items.index') }}" method="GET" class="w-full md:w-1/2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="pl-10 w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition"
                                placeholder="Cari nama alat...">
                        </form>

                        <div class="flex gap-2 w-full md:w-auto justify-end">

                            <!-- TOMBOL KHUSUS ADMIN -->
                            @if(auth()->user()->role == 'admin')
                            <!-- Tombol Approval (Badge Merah) -->
                            <a href="{{ route('admin.peminjaman') }}"
                                class="relative bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                                @if(isset($pending_count) && $pending_count > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full border-2 border-white animate-pulse">
                                    {{ $pending_count }}
                                </span>
                                @endif
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                <span class="hidden sm:inline">Approval</span>
                            </a>

                            <!-- Tombol Tambah (Membuka Modal) -->
                            <button onclick="document.getElementById('modalTambah').showModal()"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Tambah</span>
                            </button>
                            @endif

                            <!-- TOMBOL KHUSUS MAHASISWA -->
                            @if(auth()->user()->role == 'mahasiswa')
                            <a href="{{ route('peminjaman.index') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Riwayat Pinjam</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- TABEL DATA -->
                    <div class="overflow-x-auto rounded-lg border border-gray-100">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        No</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Nama Alat</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Kondisi</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Stok</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Deskripsi</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($items as $index => $item)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                        {{ $index + $items->firstItem() }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-800">
                                        {{ $item->nama_alat }}</td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(strtolower($item->kondisi) == 'baik')
                                        <span
                                            class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Baik
                                        </span>
                                        @else
                                        <span
                                            class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                                            Rusak
                                        </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($item->jumlah > 0)
                                        <span class="text-gray-700 font-bold">{{ $item->jumlah }}</span> <span
                                            class="text-xs text-gray-500">Unit</span>
                                        @else
                                        <span
                                            class="text-red-500 font-bold text-xs bg-red-50 px-2 py-1 rounded">Habis</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500 truncate max-w-xs">
                                        {{ $item->deskripsi ?? '-' }}</td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center">

                                        <!-- ========================== -->
                                        <!-- OPSI ADMIN -->
                                        <!-- ========================== -->
                                        @if(auth()->user()->role == 'admin')
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('items.edit', $item->id) }}"
                                                class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition"
                                                title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus data ini?');">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition"
                                                    title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- ========================== -->
                                        <!-- OPSI MAHASISWA -->
                                        <!-- ========================== -->
                                        @else
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Pinjam -->
                                            @if($item->jumlah > 0 && strtolower($item->kondisi) == 'baik')
                                            <a href="{{ route('peminjaman.create', $item->id) }}"
                                                class="inline-flex items-center px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition"
                                                title="Pinjam Alat">
                                                Pinjam
                                            </a>
                                            @else
                                            <span
                                                class="text-xs text-gray-400 font-bold cursor-not-allowed border border-gray-200 px-2 py-1 rounded">Tidak
                                                Tersedia</span>
                                            @endif

                                            <!-- Tombol Lapor Kerusakan (Fitur Baru) -->
                                            <a href="{{ route('laporan.create', $item->id) }}"
                                                class="p-1.5 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition border border-red-100"
                                                title="Lapor Kerusakan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            <p class="text-lg font-medium">Belum ada data inventaris.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="mt-6">
                        {{ $items->withQueryString()->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH BARANG (HANYA ADMIN) -->
    @if(auth()->user()->role == 'admin')
    <dialog id="modalTambah"
        class="modal rounded-2xl shadow-2xl p-0 w-11/12 max-w-lg backdrop:bg-gray-900/60 open:animate-fade-in">
        <div class="bg-white">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <h3 class="font-bold text-lg text-gray-800">Tambah Alat Baru</h3>
                <button onclick="document.getElementById('modalTambah').close()"
                    class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nama Alat</label>
                            <input type="text" name="nama_alat" required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition"
                                placeholder="Contoh: Mikroskop">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah</label>
                                <input type="number" name="jumlah" min="1" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kondisi</label>
                                <select name="kondisi"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition">
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi (Opsional)</label>
                            <textarea name="deskripsi" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition"
                                placeholder="Spesifikasi alat..."></textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" onclick="document.getElementById('modalTambah').close()"
                            class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition">Batal</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium shadow-md transition transform hover:-translate-y-0.5">Simpan
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>
    @endif
</x-app-layout>