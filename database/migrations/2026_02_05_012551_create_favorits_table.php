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
    Schema::create('favorits', function (Blueprint $table) {
        $table->id();

        // Relasi ke tabel Anggota
        $table->foreignId('anggota_id')->constrained('anggotas')->cascadeOnDelete();

        // Relasi ke tabel Buku
        $table->foreignId('buku_id')->constrained('bukus')->cascadeOnDelete();

        $table->timestamps(); // Berguna untuk tahu kapan dilike
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorits');
    }
};
