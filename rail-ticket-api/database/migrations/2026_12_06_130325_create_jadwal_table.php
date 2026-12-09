<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jadwal', 20)->unique(); // misal: JDW-001
            $table->string('nama_kereta');
            $table->string('stasiun_asal');
            $table->string('stasiun_tujuan');
            $table->date('tanggal');
            $table->time('jam_berangkat');
            $table->time('jam_tiba');
            $table->string('kelas', 20); // Ekonomi | Bisnis | Eksekutif
            $table->unsignedInteger('harga');
            $table->unsignedInteger('kursi_tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
