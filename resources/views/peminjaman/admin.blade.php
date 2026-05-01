<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Kelola Peminjaman (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <!-- Alert -->
                @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 m-4">
                    {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 m-4">
                    {{ session('error') }}
                </div>
                @endif

                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="overflow-x-auto relative rounded-lg border border-gray-200">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                                <tr>
                                    <th class="py-3 px-6 text-center">No</th>
                                    <th class="py-3 px-6">Peminjam</th>
                                    <th class="py-3 px-6">Barang</th>
                                    <th class="py-3 px-6 text-center">Jumlah</th>
                                    <th class="py-3 px-6">Tanggal Pinjam</th>
                                    <th class="py-3 px-6 text-center">Status</th>
                                    <th class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjamans as $index => $pinjam)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="py-4 px-6 text-center">{{ $index + 1 }}</td>
                                    <td class="py-4 px-6 font-bold">{{ $pinjam->user->name }}</td>
                                    <td class="py-4 px-6 text-blue-600">{{ $pinjam->item->nama_alat ?? 'Item Hapus' }}
                                    </td>
                                    <td class="py-4 px-6 text-center font-bold">{{ $pinjam->jumlah_pinjam }}</td>
                                    <td class="py-4 px-6">
                                        {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M') }} s/d
                                        {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                    </td>

                                    <td class="py-4 px-6 text-center">
                                        @if($pinjam->status == 'menunggu')
                                        <span
                                            class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Menunggu</span>
                                        @elseif($pinjam->status == 'disetujui')
                                        <span
                                            class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Dipinjam</span>
                                        @elseif($pinjam->status == 'kembali')
                                        <span
                                            class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">Dikembalikan</span>
                                        @else
                                        <span
                                            class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Ditolak</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-center">
                                        @if($pinjam->status == 'menunggu')
                                        <div class="flex justify-center gap-2">
                                            <!-- Tombol Setuju -->
                                            <form action="{{ route('peminjaman.updateStatus', $pinjam->id) }}"
                                                method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-bold shadow">
                                                    Setuju
                                                </button>
                                            </form>

                                            <!-- Tombol Tolak -->
                                            <form action="{{ route('peminjaman.updateStatus', $pinjam->id) }}"
                                                method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold shadow"
                                                    onclick="return confirm('Tolak pengajuan ini?')">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>

                                        @elseif($pinjam->status == 'disetujui')
                                        <!-- Tombol Pengembalian (Jika barang sudah dipinjam dan dikembalikan) -->
                                        <form action="{{ route('peminjaman.updateStatus', $pinjam->id) }}"
                                            method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="kembali">
                                            <button type="submit"
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold shadow"
                                                onclick="return confirm('Barang sudah dikembalikan?')">
                                                Selesai / Kembali
                                            </button>
                                        </form>
                                        @else
                                        <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">Tidak ada pengajuan pinjaman.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>