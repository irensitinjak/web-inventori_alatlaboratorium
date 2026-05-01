<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanKerusakanController extends Controller
{
    // 1. TAMPILKAN DAFTAR LAPORAN (Admin melihat semua, User melihat punya sendiri)
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $laporans = LaporanKerusakan::with(['user', 'item'])->latest()->paginate(10);
        } else {
            $laporans = LaporanKerusakan::with(['item'])->where('user_id', Auth::id())->latest()->paginate(10);
        }
        return view('laporan.index', compact('laporans'));
    }

    // 2. FORM LAPORAN (Saat tombol "Lapor" diklik di daftar barang)
    public function create($item_id)
    {
        $item = Item::findOrFail($item_id);
        return view('laporan.create', compact('item'));
    }

    // 3. SIMPAN LAPORAN
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'deskripsi_kerusakan' => 'required|string',
        ]);

        LaporanKerusakan::create([
            'user_id' => Auth::id(),
            'item_id' => $request->item_id,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('items.index')->with('success', 'Laporan kerusakan berhasil dikirim. Terima kasih!');
    }

    // 4. UPDATE STATUS (Khusus Admin)
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $laporan = LaporanKerusakan::findOrFail($id);
        $laporan->update([
            'status' => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin
        ]);

        // OPSIONAL: Jika status 'selesai' (rusak parah), Admin bisa pilih kurangi stok otomatis
        // Disini kita hanya ubah status laporan saja agar aman.

        return back()->with('success', 'Status laporan diperbarui!');
    }
}