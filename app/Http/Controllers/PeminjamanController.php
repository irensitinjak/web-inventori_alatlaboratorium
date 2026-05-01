<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LaporanKerusakan; 
use Illuminate\Support\Facades\DB; 

class PeminjamanController extends Controller
{
    // ==========================================
    // BAGIAN 1: FITUR MAHASISWA (USER)
    // ==========================================

    /**
     * 1. CREATE: Menampilkan form peminjaman
     */
    public function create($item_id)
    {
        $item = Item::findOrFail($item_id);
        return view('peminjaman.create', compact('item'));
    }

    /**
     * 2. STORE: Memproses pengajuan pinjaman
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'required|string|max:255',
        ]);

        $item = Item::findOrFail($request->item_id);
        
        // 2. Cek apakah stok cukup saat pengajuan
        if ($request->jumlah_pinjam > $item->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi! Sisa stok: ' . $item->jumlah);
        }

        // 3. Simpan ke database (Status awal: menunggu)
        Peminjaman::create([
            'user_id' => Auth::id(),
            'item_id' => $request->item_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu', 
            'keterangan' => $request->keterangan,
        ]);

        // 4. Arahkan ke halaman Riwayat Peminjaman
        return redirect()->route('peminjaman.index')
                         ->with('success', 'Pengajuan berhasil dikirim! Menunggu persetujuan Admin.');
    }
    
    /**
     * 3. INDEX: Menampilkan Riwayat Peminjaman Saya
     */
    public function index()
    {
        // PERBAIKAN DI SINI:
        // Menambahkan 'user' ke dalam with() agar view bisa menampilkan nama peminjam
        $peminjamans = Peminjaman::with(['item', 'user'])
                        ->where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();
                        
        return view('peminjaman.index', compact('peminjamans'));
    }


    // ==========================================
    // BAGIAN 2: FITUR ADMIN
    // ==========================================

    /**
     * 4. ADMIN INDEX: Menampilkan daftar semua request
     */
    public function adminIndex()
    {
        // Keamanan: Hanya admin yang boleh akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak');
        }

        // Ambil data. Urutkan agar status 'menunggu' muncul paling atas.
        $peminjamans = Peminjaman::with(['user', 'item'])
                        ->orderByRaw("CASE WHEN status = 'menunggu' THEN 1 ELSE 2 END")
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('peminjaman.admin', compact('peminjamans'));
    }

    /**
     * 5. UPDATE STATUS: Proses Setujui / Tolak / Kembali
     */
    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak');
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $item = Item::findOrFail($peminjaman->item_id);
        $statusBaru = $request->status; // Input dari form

        // --- SKENARIO 1: ADMIN MENYETUJUI ---
        // (Hanya kurangi stok jika status sebelumnya 'menunggu')
        if ($statusBaru == 'disetujui' && $peminjaman->status == 'menunggu') {
            // Cek stok fisik lagi untuk keamanan
            if ($item->jumlah < $peminjaman->jumlah_pinjam) {
                return back()->with('error', 'Gagal menyetujui! Stok barang saat ini tidak cukup.');
            }
            
            // KURANGI STOK BARANG
            $item->decrement('jumlah', $peminjaman->jumlah_pinjam);
        }

        // --- SKENARIO 2: BARANG DIKEMBALIKAN ---
        // (Hanya kembalikan stok jika status sebelumnya 'disetujui')
        if ($statusBaru == 'kembali' && $peminjaman->status == 'disetujui') {
            // KEMBALIKAN STOK BARANG
            $item->increment('jumlah', $peminjaman->jumlah_pinjam);
        }

        // --- SKENARIO 3: DITOLAK ---
        // (Tidak ada perubahan stok, hanya ganti status)

        // Simpan Perubahan Status ke Database
        $peminjaman->update(['status' => $statusBaru]);

        return back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }

    /**
     * MAHASISWA MENGEMBALIKAN BARANG
     */
    public function kembalikan(Request $request, $id)
    {
        $request->validate([
            'kondisi_akhir' => 'required|in:baik,rusak',
            'keterangan_rusak' => 'nullable|required_if:kondisi_akhir,rusak|string',
        ]);

        // Gunakan DB Transaction agar data konsisten (aman)
        DB::transaction(function () use ($request, $id) {
            $peminjaman = Peminjaman::findOrFail($id);
            $item = Item::findOrFail($peminjaman->item_id);

            // Pastikan yang mengembalikan adalah peminjamnya
            if (Auth::id() !== $peminjaman->user_id) {
                abort(403, 'Anda tidak berhak mengembalikan barang ini.');
            }

            // SKENARIO 1: BARANG KEMBALI BAIK
            if ($request->kondisi_akhir == 'baik') {
                // Stok kembali ke gudang
                $item->increment('jumlah', $peminjaman->jumlah_pinjam);
                
                // Update status peminjaman
                $peminjaman->update([
                    'status' => 'kembali',
                    'tanggal_kembali' => now(), // Catat waktu real pengembalian
                ]);
            } 
            
            // SKENARIO 2: BARANG KEMBALI RUSAK
            else {
                // Stok TIDAK bertambah (karena rusak/hilang)
                // ATAU stok bertambah tapi kondisinya diubah (tergantung kebijakan). 
                // Di sini kita asumsikan stok fisik bertambah tapi perlu perbaikan.
                // $item->increment('jumlah', $peminjaman->jumlah_pinjam); // Uncomment jika stok fisik tetap dihitung meski rusak
                
                // Update status peminjaman
                $peminjaman->update([
                    'status' => 'kembali',
                    'tanggal_kembali' => now(),
                ]);

                // OTOMATIS BUAT LAPORAN KERUSAKAN
                LaporanKerusakan::create([
                    'user_id' => Auth::id(),
                    'item_id' => $item->id,
                    'deskripsi_kerusakan' => 'Dilaporkan saat pengembalian: ' . $request->keterangan_rusak,
                    'status' => 'menunggu',
                ]);
            }
        });

        return back()->with('success', 'Barang berhasil dikembalikan. Terima kasih!');
    }
}