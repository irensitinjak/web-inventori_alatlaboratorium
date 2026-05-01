<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Daftar Laporan Kerusakan</h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6">

                @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}</div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pelapor</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Keterangan
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                                @if(auth()->user()->role == 'admin')
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi Admin
                                </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($laporans as $lapor)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $lapor->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $lapor->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $lapor->item->nama_alat }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                                    {{ $lapor->deskripsi_kerusakan }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($lapor->status == 'menunggu')
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">Menunggu</span>
                                    @elseif($lapor->status == 'proses')
                                    <span
                                        class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">Diperbaiki</span>
                                    @elseif($lapor->status == 'selesai')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded">Selesai</span>
                                    @else
                                    <span
                                        class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">Ditolak</span>
                                    @endif
                                </td>

                                @if(auth()->user()->role == 'admin')
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('laporan.update', $lapor->id) }}" method="POST"
                                        class="flex flex-col gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="text-xs rounded border-gray-300 p-1">
                                            <option value="menunggu"
                                                {{ $lapor->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="proses" {{ $lapor->status == 'proses' ? 'selected' : '' }}>
                                                Proses Perbaikan</option>
                                            <option value="selesai" {{ $lapor->status == 'selesai' ? 'selected' : '' }}>
                                                Selesai</option>
                                        </select>
                                        <input type="text" name="tanggapan_admin" placeholder="Catatan admin..."
                                            class="text-xs rounded border-gray-300 p-1"
                                            value="{{ $lapor->tanggapan_admin }}">
                                        <button type="submit"
                                            class="bg-gray-800 text-white text-xs px-2 py-1 rounded hover:bg-gray-700">Update</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">Belum ada laporan kerusakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $laporans->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>