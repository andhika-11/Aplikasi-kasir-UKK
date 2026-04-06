<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();

            // --- RELASI KE ANGGOTA ---
            $table->unsignedBigInteger('id_anggota');
            $table->foreign('id_anggota')->references('id')->on('anggotas')->cascadeOnDelete();

            // --- RELASI KE BUKU ---
            $table->unsignedBigInteger('id_buku');
            $table->foreign('id_buku')->references('id')->on('bukus')->cascadeOnDelete();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // Batas waktu (Deadline)

            // --- KOLOM BARU UNTUK FITUR DENDA ---
            $table->date('tanggal_pengembalian')->nullable(); // Tanggal asli dikembalikan
            $table->integer('denda')->default(0); // Nominal denda

            // Status ditambahkan 'Terlambat'
            $table->enum('status_peminjaman', ['Dipinjam', 'Kembali', 'Terlambat'])->default('Dipinjam');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
