<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Lapor Kerusakan Barang</h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Barang</h3>
                <div class="bg-red-50 p-4 rounded-lg border border-red-100 mb-6 flex items-start gap-4">
                    <div class="bg-red-100 p-2 rounded-full text-red-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-red-800">{{ $item->nama_alat }}</p>
                        <p class="text-sm text-red-600">Stok saat ini: {{ $item->jumlah }} | Kondisi Database:
                            {{ ucfirst($item->kondisi) }}</p>
                    </div>
                </div>

                <form action="{{ route('laporan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Kerusakan</label>
                        <textarea name="deskripsi_kerusakan" rows="4" required
                            class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring focus:ring-red-200 transition"
                            placeholder="Jelaskan bagian mana yang rusak dan penyebabnya (jika tahu)..."></textarea>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('items.index') }}"
                            class="px-4 py-2 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300 transition">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow-md transition">Kirim
                            Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>