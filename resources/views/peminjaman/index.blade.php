<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Riwayat Peminjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Tombol Kembali -->
            <div class="mb-4">
                <a href="{{ route('items.index') }}"
                    class="text-gray-500 hover:text-emerald-600 flex items-center transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Barang
                </a>
            </div>

            <!-- Pesan Sukses -->
            @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-4 rounded shadow-sm"
                role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Barang</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Jumlah</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Tgl Pinjam</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Batas Kembali</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($peminjamans as $index => $pinjam)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-center text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-800">
                                    {{ $pinjam->item->nama_alat ?? 'Item dihapus' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">{{ $pinjam->jumlah_pinjam }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($pinjam->status == 'menunggu')
                                    <span
                                        class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                    @elseif($pinjam->status == 'disetujui')
                                    <span
                                        class="px-2 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 animate-pulse">Sedang
                                        Dipinjam</span>
                                    @elseif($pinjam->status == 'ditolak')
                                    <span
                                        class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                    @elseif($pinjam->status == 'kembali')
                                    <span
                                        class="px-2 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">Selesai</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <!-- TOMBOL KEMBALIKAN (Hanya muncul jika status 'disetujui') -->
                                    @if($pinjam->status == 'disetujui')
                                    <button data-id="{{ $pinjam->id }}" data-nama="{{ $pinjam->item->nama_alat }}"
                                        onclick="openModal(this)"
                                        class="px-3 py-1.5 bg-emerald-600 text-white text-xs rounded-lg hover:bg-emerald-700">
                                        Kembalikan
                                    </button>

                                    @else
                                    <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500">Belum ada riwayat
                                    peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI PENGEMBALIAN -->
    <dialog id="modalKembali" class="modal rounded-2xl shadow-2xl p-0 w-11/12 max-w-md backdrop:bg-gray-900/60">
        <div class="bg-white">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <h3 class="font-bold text-lg text-gray-800">Pengembalian Barang</h3>
                <button onclick="document.getElementById('modalKembali').close()"
                    class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <!-- Form akan diisi action secara dinamis lewat JS -->
                <form id="formKembali" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4 text-center">
                        <p class="text-sm text-gray-500">Anda akan mengembalikan:</p>
                        <p class="text-xl font-bold text-gray-800" id="namaBarangModal">-</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Bagaimana kondisi barang saat
                                ini?</label>
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Pilihan Baik -->
                                <label class="cursor-pointer">
                                    <input type="radio" name="kondisi_akhir" value="baik" class="peer sr-only" checked
                                        onchange="toggleKeterangan(false)">
                                    <div
                                        class="p-3 text-center border-2 border-gray-200 rounded-xl peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:bg-gray-50 transition">
                                        <div class="font-bold">👍 Kondisi Baik</div>
                                        <div class="text-xs text-gray-500 mt-1">Tidak ada kerusakan</div>
                                    </div>
                                </label>

                                <!-- Pilihan Rusak -->
                                <label class="cursor-pointer">
                                    <input type="radio" name="kondisi_akhir" value="rusak" class="peer sr-only"
                                        onchange="toggleKeterangan(true)">
                                    <div
                                        class="p-3 text-center border-2 border-gray-200 rounded-xl peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 hover:bg-gray-50 transition">
                                        <div class="font-bold">⚠️ Rusak / Hilang</div>
                                        <div class="text-xs text-gray-500 mt-1">Perlu lapor admin</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Keterangan Rusak (Hidden by default) -->
                        <div id="divKeterangan" class="hidden">
                            <label class="block text-sm font-bold text-red-600 mb-1">Jelaskan Kerusakannya:</label>
                            <textarea name="keterangan_rusak" rows="3"
                                class="w-full rounded-lg border-red-300 focus:border-red-500 focus:ring focus:ring-red-200 transition"
                                placeholder="Contoh: Lensa retak karena terjatuh..."></textarea>
                            <p class="text-xs text-gray-500 mt-1">*Laporan kerusakan akan otomatis dibuat.</p>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" onclick="document.getElementById('modalKembali').close()"
                            class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition">Batal</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium shadow-md transition">Konfirmasi
                            Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <!-- SCRIPT UNTUK MODAL -->
    <script>
    function bukaModalKembali(id, namaBarang) {
        // Set Nama Barang di Modal
        document.getElementById('namaBarangModal').innerText = namaBarang;

        // Set Action Form (Route dinamis)
        let form = document.getElementById('formKembali');
        form.action = "/peminjaman/" + id + "/kembalikan";

        // Reset Form
        form.reset();
        toggleKeterangan(false);

        // Buka Modal
        document.getElementById('modalKembali').showModal();
    }

    function toggleKeterangan(isRusak) {
        let div = document.getElementById('divKeterangan');
        if (isRusak) {
            div.classList.remove('hidden');
            div.querySelector('textarea').required = true;
        } else {
            div.classList.add('hidden');
            div.querySelector('textarea').required = false;
        }
    }
    </script>
</x-app-layout>