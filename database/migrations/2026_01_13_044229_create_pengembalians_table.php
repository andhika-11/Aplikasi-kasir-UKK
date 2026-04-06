<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id();

            // Relasi (Copy dari Peminjaman)
            $table->foreignId('id_anggota')->constrained('anggotas');
            $table->foreignId('id_buku')->constrained('bukus');

            // Tanggal - Tanggal Penting
            $table->date('tanggal_pinjam_dulu');        // Kapan minjamnya
            $table->date('tanggal_kembali_rencana');    // <--- INI YANG TADI ERROR (HILANG)
            $table->date('tanggal_dikembalikan');       // Kapan beneran dikembalikan

            // Denda
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
