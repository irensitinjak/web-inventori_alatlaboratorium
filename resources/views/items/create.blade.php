<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Tambah Data Alat Laboratorium') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <!-- Form Tambah Data (Ke items.store) -->
                    <form action="{{ route('items.store') }}" method="POST">
                        @csrf

                        <!-- Nama Alat -->
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Nama Alat</label>
                            <input type="text" name="nama_alat"
                                class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm"
                                placeholder="Contoh: Mikroskop Digital" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Jumlah -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 mb-1">Jumlah Unit</label>
                                <input type="number" name="jumlah"
                                    class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm"
                                    min="1" placeholder="0" required>
                            </div>

                            <!-- Kondisi -->
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 mb-1">Kondisi Alat</label>
                                <select name="kondisi"
                                    class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm">
                                    <option value="Baik">Baik (Layak Pakai)</option>
                                    <option value="Rusak">Rusak / Perlu Perbaikan</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end gap-3 mt-4">
                            <a href="{{ route('items.index') }}"
                                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg shadow transition">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow transition">
                                Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>