<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_alat',
        'jumlah',
        'kondisi',
        'deskripsi',
    ];

    // Relasi ke Peminjaman (Satu alat bisa dipinjam berkali-kali)
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}