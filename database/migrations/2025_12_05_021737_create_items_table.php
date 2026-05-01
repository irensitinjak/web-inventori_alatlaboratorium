<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Syarat PDF
        $table->string('nama_alat');
        $table->string('kategori'); // Misal: Gelas, Mesin, Bahan Kimia
        $table->integer('jumlah');
        $table->string('kondisi'); // Misal: Baik, Rusak, Perlu Perbaikan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};