<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('anggotas', function (Blueprint $table) {
        $table->id();
        $table->string('nis', 20)->unique();

        // --- WAJIB TAMBAHKAN INI ---
        $table->string('nama_anggota');

        $table->string('username', 50)->unique();
        $table->string('password');
        $table->string('kelas', 20)->nullable();
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->string('foto')->nullable();

        $table->unsignedBigInteger('id_admin')->nullable();
        $table->foreign('id_admin')->references('id_admin')->on('admins')->nullOnDelete();

        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
