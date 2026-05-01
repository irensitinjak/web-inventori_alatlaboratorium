<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('laporan_kerusakans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pelapor
        $table->foreignId('item_id')->constrained()->onDelete('cascade'); // Barang yang rusak
        $table->text('deskripsi_kerusakan');
        // Status laporan: Menunggu konfirmasi, Sedang diperbaiki, atau Selesai
        $table->enum('status', ['menunggu', 'proses', 'selesai', 'ditolak'])->default('menunggu');
        $table->text('tanggapan_admin')->nullable(); // Catatan dari admin
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};