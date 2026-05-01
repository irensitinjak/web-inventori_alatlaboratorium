<x-app-layout>
    <x-slot name="header"></x-slot>

    <!-- CONTAINER UTAMA (Mirip layout admin di gambar referensi) -->
    <div class="flex min-h-screen bg-gray-100 font-sans">

        <!-- SIDEBAR BIRU (Agar mirip gambar referensi) -->
        <aside class="w-64 bg-blue-600 hidden md:flex flex-col text-white">
            <div class="h-16 flex items-center justify-center font-bold text-xl shadow-md bg-blue-700">
                INVENTORI
            </div>
            <nav class="flex-1 px-2 py-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-blue-700 rounded-md">
                    <span class="mr-3">🏠</span> Dashboard
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 hover:bg-blue-500 rounded-md transition opacity-50 cursor-not-allowed">
                    <span class="mr-3">📦</span> Master Barang
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 hover:bg-blue-500 rounded-md transition opacity-50 cursor-not-allowed">
                    <span class="mr-3">👤</span> Master Customer
                </a>
                <div class="mt-8 px-4 text-xs uppercase text-blue-300 font-semibold">Pengaturan</div>
                <a href="#"
                    class="flex items-center px-4 py-3 bg-blue-800 text-white rounded-md border-l-4 border-white">
                    <span class="mr-3">🏢</span> Profil Toko
                </a>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col">

            <!-- HEADER PUTIH -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Profil Toko / Lab</h2>
                <a href="{{ route('dashboard') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm flex items-center shadow">
                    ⬅ Kembali
                </a>
            </header>

            <!-- FORMULIR (MENIRU GAMBAR REFERENSI) -->
            <div class="p-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden max-w-4xl mx-auto">

                    <!-- Title Card -->
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-600">Isi Form Dibawah Ini!</h3>
                    </div>

                    <div class="p-6 space-y-6">

                        <!-- Input 1: Nama Toko -->
                        <div>
                            <label class="block font-bold text-gray-500 mb-2">Nama Toko / Lab :</label>
                            <input type="text" value="Laboratorium Teknologi Informasi" readonly
                                class="w-full bg-gray-200 border-gray-300 rounded-md text-gray-700 py-3 px-4 focus:ring-0 focus:border-gray-300">
                        </div>

                        <!-- Input 2: Nama Pemilik -->
                        <div>
                            <label class="block font-bold text-gray-500 mb-2">Nama Pemilik / Admin :</label>
                            <input type="text" value="{{ Auth::user()->name }}" readonly
                                class="w-full bg-gray-200 border-gray-300 rounded-md text-gray-700 py-3 px-4 focus:ring-0 focus:border-gray-300">
                        </div>

                        <!-- Input 3: No Telepon -->
                        <div>
                            <label class="block font-bold text-gray-500 mb-2">No Telepon :</label>
                            <input type="text" value="081299764535"
                                class="w-full bg-gray-200 border-gray-300 rounded-md text-gray-700 py-3 px-4 focus:ring-0 focus:border-gray-300">
                        </div>

                        <!-- Input 4: Alamat -->
                        <div>
                            <label class="block font-bold text-gray-500 mb-2">Alamat :</label>
                            <textarea rows="3"
                                class="w-full bg-gray-200 border-gray-300 rounded-md text-gray-700 py-3 px-4 focus:ring-0 focus:border-gray-300">Jalan Pendidikan No. 1, Gedung Laboratorium Terpadu</textarea>
                        </div>

                    </div>

                    <!-- Tombol Aksi (Warna-warni sesuai gambar) -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex gap-3">
                        <button
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow flex items-center">
                            <span class="mr-2">💾</span> Simpan
                        </button>
                        <button
                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded shadow flex items-center">
                            <span class="mr-2">✏️</span> Ubah
                        </button>
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded shadow flex items-center">
                            <span class="mr-2">❌</span> Batal
                        </button>
                    </div>

                </div>
            </div>
        </main>
    </div>
</x-app-layout>