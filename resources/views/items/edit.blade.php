<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Alat') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">

                    <!-- Header Form -->
                    <div class="mb-6 border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-800">Edit Inventaris</h3>
                        <p class="text-sm text-gray-500">Ubah data alat laboratorium di bawah ini.</p>
                    </div>

                    <!-- FORMULIR EDIT -->
                    <!-- Perhatikan route mengarah ke items.update dengan ID item -->
                    <form action="{{ route('items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Wajib ada untuk proses UPDATE di Laravel -->

                        <div class="grid grid-cols-1 gap-6 mb-6">

                            <!-- 1. Nama Alat -->
                            <div>
                                <label for="nama_alat" class="block mb-2 text-sm font-medium text-gray-700">Nama
                                    Alat</label>
                                <input type="text" name="nama_alat" id="nama_alat"
                                    value="{{ old('nama_alat', $item->nama_alat) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                            </div>

                            <!-- 2. Jumlah (Angka) -->
                            <div>
                                <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-700">Jumlah
                                    Unit</label>
                                <input type="number" name="jumlah" id="jumlah" min="1"
                                    value="{{ old('jumlah', $item->jumlah) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                            </div>

                            <!-- 3. Kondisi (Pilihan) -->
                            <div>
                                <label for="kondisi" class="block mb-2 text-sm font-medium text-gray-700">Kondisi
                                    Alat</label>
                                <div class="flex gap-4">
                                    <!-- Pilihan BAIK -->
                                    <label
                                        class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-green-50 w-full transition {{ $item->kondisi == 'Baik' ? 'bg-green-50 border-green-500 ring-1 ring-green-500' : '' }}">
                                        <input type="radio" name="kondisi" value="Baik"
                                            class="text-green-600 focus:ring-green-500"
                                            {{ $item->kondisi == 'Baik' ? 'checked' : '' }}>
                                        <span class="ml-2 font-medium text-gray-700">Baik (Layak Pakai)</span>
                                    </label>

                                    <!-- Pilihan RUSAK -->
                                    <label
                                        class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-red-50 w-full transition {{ $item->kondisi == 'Rusak' ? 'bg-red-50 border-red-500 ring-1 ring-red-500' : '' }}">
                                        <input type="radio" name="kondisi" value="Rusak"
                                            class="text-red-600 focus:ring-red-500"
                                            {{ $item->kondisi == 'Rusak' ? 'checked' : '' }}>
                                        <span class="ml-2 font-medium text-gray-700">Rusak / Perlu Perbaikan</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end gap-4 mt-8 pt-4 border-t">
                            <a href="{{ route('items.index') }}"
                                class="text-gray-500 hover:text-gray-700 font-medium text-sm">Batal</a>
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transform hover:-translate-y-0.5 transition duration-200">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>