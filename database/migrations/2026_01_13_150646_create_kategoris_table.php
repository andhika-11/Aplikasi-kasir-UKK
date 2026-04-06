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
        // 1. BUAT TABEL KATEGORIS
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori'); // Contoh: Novel, Fiksi, Sains
            $table->timestamps();
        });

        // 2. BUAT TABEL PIVOT (RELASI BUKU <-> KATEGORI)
        Schema::create('buku_kategori', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel BUKUS
            // Pastikan tabel 'bukus' sudah dibuat di file migration sebelumnya
            $table->foreignId('buku_id')
                  ->constrained('bukus')
                  ->cascadeOnDelete();

            // Relasi ke tabel KATEGORIS (yang baru saja dibuat di atas)
            $table->foreignId('kategori_id')
                  ->constrained('kategoris')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus tabel pivot DULUAN (karena dia punya foreign key)
        Schema::dropIfExists('buku_kategori');

        // Baru hapus tabel kategoris
        Schema::dropIfExists('kategoris');
    }
};
