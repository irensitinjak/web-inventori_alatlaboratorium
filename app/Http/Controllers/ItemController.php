<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman; // Penting untuk notifikasi badge
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    /**
     * 1. INDEX: Menampilkan daftar barang
     * (Bisa diakses Admin & Mahasiswa)
     */
    public function index(Request $request)
    {
        // A. Logika Pencarian
        $search = $request->input('search');

        // B. Ambil Data Barang
        $items = Item::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc') // Urutkan dari terbaru
            ->paginate(10); // 10 Data per halaman

        // C. Hitung Notifikasi (Badge Merah untuk Admin)
        // Cek dulu apakah tabel peminjaman sudah ada untuk menghindari error
        $pending_count = 0;
        try {
            // Hanya hitung jika user adalah admin, resource hemat
            if (Auth::check() && Auth::user()->role == 'admin') {
                $pending_count = Peminjaman::where('status', 'menunggu')->count();
            }
        } catch (\Exception $e) {
            $pending_count = 0;
        }

        return view('items.index', compact('items', 'pending_count'));
    }

    /**
     * 2. CREATE: Menampilkan form tambah (Admin Only)
     */
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak.');
        }
        return view('items.create');
    }

    /**
     * 3. STORE: Menyimpan barang baru (Admin Only)
     */
    public function store(Request $request)
    {
        // Cek Keamanan: Hanya Admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak. Hanya Admin yang boleh menambah alat.');
        }

        // Validasi Input
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jumlah'    => 'required|integer|min:1',
            'kondisi'   => 'required|string',
            'deskripsi' => 'nullable|string', // Tambahkan deskripsi sesuai migration
        ]);

        // Simpan ke Database
        // Perbaikan: Gunakan Item::create, bukan lewat user relation agar tidak butuh user_id di tabel items
        Item::create([
            'nama_alat' => $request->nama_alat,
            'jumlah'    => $request->jumlah,
            'kondisi'   => $request->kondisi,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('items.index')
                         ->with('success', 'Alat berhasil ditambahkan ke inventaris!');
    }

    /**
     * 4. EDIT: Menampilkan form edit (Admin Only)
     */
    public function edit(Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak.');
        }

        // Jika Anda menggunakan Modal di index, fungsi ini mungkin tidak terpakai, 
        // tapi tetap disiapkan jika ingin edit di halaman terpisah.
        return view('items.edit', compact('item'));
    }

    /**
     * 5. UPDATE: Memperbarui data barang (Admin Only)
     */
    public function update(Request $request, Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak.');
        }

        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jumlah'    => 'required|integer|min:0',
            'kondisi'   => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        $item->update([
            'nama_alat' => $request->nama_alat,
            'jumlah'    => $request->jumlah,
            'kondisi'   => $request->kondisi,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('items.index')
                         ->with('success', 'Data alat berhasil diperbarui!');
    }

    /**
     * 6. DESTROY: Menghapus barang (Admin Only)
     */
    public function destroy(Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak.');
        }

        $item->delete();

        return redirect()->route('items.index')
                         ->with('success', 'Alat berhasil dihapus dari inventaris!');
    }

    /**
     * 7. LAPORAN: Halaman cetak PDF (Admin Only)
     */
    public function laporan()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak.');
        }

        // Ambil SEMUA data (tanpa pagination)
        $items = Item::orderBy('created_at', 'desc')->get();

        // Hitung Ringkasan untuk Header Laporan
        // Menggunakan sum('jumlah') agar menghitung total FISIK barang
        $total_alat  = $items->sum('jumlah'); 
        
        // Menggunakan count() untuk menghitung total JUDUL barang
        $total_jenis = $items->count();       
        
        // Filter kondisi (Case insensitive handle bisa ditambahkan jika perlu)
        $total_baik  = $items->where('kondisi', 'baik')->sum('jumlah'); 
        $total_rusak = $items->where('kondisi', 'rusak')->sum('jumlah');

        // Pastikan view 'items.laporan' sudah dibuat
        return view('items.laporan', compact('items', 'total_alat', 'total_jenis', 'total_baik', 'total_rusak'));
    }
}