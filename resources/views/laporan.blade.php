<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight no-print">
            {{ __('Laporan Inventaris') }}
        </h2>
    </x-slot>

    <!-- CSS KHUSUS UNTUK CETAK/PRINT -->
    <style>
    @media print {

        /* Sembunyikan elemen navigasi, header, dan tombol saat dicetak */
        nav,
        header,
        .no-print {
            display: none !important;
        }

        /* Atur background putih bersih */
        body,
        .min-h-screen {
            background-color: white !important;
        }

        /* Pastikan tabel tercetak rapi */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black !important;
            padding: 8px;
            color: black !important;
        }

        /* Tampilkan area tanda tangan */
        .signature-area {
            display: flex !important;
        }
    }
    </style>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- TOMBOL AKSI (Hanya tampil di layar) -->
            <div class="flex justify-end mb-4 gap-3 no-print">
                <a href="{{ route('items.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded shadow hover:bg-gray-600">
                    &larr; Kembali
                </a>
                <button onclick="window.print()"
                    class="px-4 py-2 bg-green-600 text-white font-bold rounded shadow hover:bg-green-700 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Cetak Laporan / Simpan PDF
                </button>
            </div>

            <!-- KERTAS LAPORAN -->
            <div class="bg-white p-8 shadow-xl sm:rounded-lg text-gray-900 border border-gray-200">

                <!-- KOP SURAT / JUDUL -->
                <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                    <h1 class="text-3xl font-bold uppercase tracking-wider">Laporan Inventaris</h1>
                    <h2 class="text-xl font-semibold text-gray-600 mt-1">Laboratorium Teknologi</h2>
                    <p class="text-sm text-gray-500 mt-1">Dicetak pada:
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>

                <!-- RINGKASAN DATA -->
                <div class="grid grid-cols-3 gap-4 mb-8 text-center">
                    <div class="p-4 border border-gray-300 rounded bg-gray-50">
                        <span class="block text-gray-500 text-sm">Total Aset</span>
                        <span class="text-2xl font-bold">{{ $total_alat }} <span
                                class="text-sm font-normal">Item</span></span>
                    </div>
                    <div class="p-4 border border-green-200 rounded bg-green-50">
                        <span class="block text-green-700 text-sm">Kondisi Baik</span>
                        <span class="text-2xl font-bold text-green-700">{{ $total_baik }}</span>
                    </div>
                    <div class="p-4 border border-red-200 rounded bg-red-50">
                        <span class="block text-red-700 text-sm">Kondisi Rusak</span>
                        <span class="text-2xl font-bold text-red-700">{{ $total_rusak }}</span>
                    </div>
                </div>

                <!-- TABEL DATA -->
                <table class="w-full text-sm text-left border border-gray-300">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-3 text-center w-12">No</th>
                            <th class="border border-gray-300 px-4 py-3">Nama Alat</th>
                            <th class="border border-gray-300 px-4 py-3 text-center">Jumlah</th>
                            <th class="border border-gray-300 px-4 py-3 text-center">Kondisi</th>
                            <th class="border border-gray-300 px-4 py-3 text-center">Tanggal Input</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $item)
                        <tr>
                            <td class="border border-gray-300 px-4 py-3 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-300 px-4 py-3 font-medium">{{ $item->nama_alat }}</td>
                            <td class="border border-gray-300 px-4 py-3 text-center">{{ $item->jumlah }}</td>
                            <td class="border border-gray-300 px-4 py-3 text-center">
                                @if($item->kondisi == 'Baik')
                                <span class="font-bold text-green-700">Baik</span>
                                @else
                                <span class="font-bold text-red-700">Rusak</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-500">
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="border border-gray-300 px-4 py-8 text-center text-gray-500">
                                Tidak ada data untuk ditampilkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- AREA TANDA TANGAN (Biasanya dibutuhkan untuk laporan resmi) -->
                <div class="mt-16 flex justify-end">
                    <div class="text-center w-64">
                        <p class="mb-20">Mengetahui,<br>Kepala Laboratorium</p>
                        <p class="font-bold underline">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">NIP. .......................</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>