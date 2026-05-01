<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'peminjamans';

    /**
     * Mass Assignment:
     * Menentukan kolom mana saja yang BOLEH diisi secara massal
     * (misal: saat menggunakan Peminjaman::create di Controller).
     */
    protected $fillable = [
        'user_id',
        'item_id',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'keterangan',
    ];

    /**
     * Relasi: Setiap Peminjaman milik satu User (Mahasiswa/Peminjam).
     * Laravel akan otomatis mencari kolom 'user_id'.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Setiap Peminjaman meminjam satu Item (Alat).
     * Laravel akan otomatis mencari kolom 'item_id'.
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}