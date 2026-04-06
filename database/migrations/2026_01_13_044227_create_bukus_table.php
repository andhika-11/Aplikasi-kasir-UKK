<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('bukus', function (Blueprint $table) { // Pastikan nama tabel 'bukus'
        $table->id();
        $table->string('judul');
        $table->string('penulis');
        $table->string('penerbit');
        $table->integer('tahun');
        $table->integer('stok');
        $table->text('deskripsi')->nullable();
        $table->string('cover')->nullable(); // <--- WAJIB ADA AGAR TIDAK ERROR
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
