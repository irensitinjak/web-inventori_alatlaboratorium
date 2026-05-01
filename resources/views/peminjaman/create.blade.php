<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Formulir Peminjaman Alat') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <div class="p-6 bg-white border-b border-gray-200">

                    <!-- Detail Barang -->
                    <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500">
                        <h4 class="text-lg font-bold text-gray-800">Alat yang akan dipinjam: <span
                                class="text-blue-600">{{ $item->nama_alat }}</span></h4>
                        <p class="text-gray-600">Stok Tersedia Saat Ini: <strong>{{ $item->jumlah }} Unit</strong></p>
                    </div>

                    <!-- Form Input -->
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">

                        <!-- Input Jumlah -->
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Jumlah Pinjam</label>
                            <input type="number" name="jumlah_pinjam"
                                class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                max="{{ $item->jumlah }}" min="1" required placeholder="Masukkan jumlah alat">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Input Tanggal Pinjam -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 mb-1">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam"
                                    class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                    required>
                            </div>

                            <!-- Input Tanggal Kembali -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 mb-1">Rencana Tanggal
                                    Kembali</label>
                                <input type="date" name="tanggal_kembali"
                                    class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                    required>
                            </div>
                        </div>

                        <!-- Input Keperluan -->
                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Keperluan Peminjaman</label>
                            <textarea name="keterangan" rows="3"
                                class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                placeholder="Contoh: Untuk keperluan Praktikum Fisika Dasar modul Optik"
                                required></textarea>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('items.index') }}"
                                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg shadow transition">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow transition">
                                Ajukan Peminjaman
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>