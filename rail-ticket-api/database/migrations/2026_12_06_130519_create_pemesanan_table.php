<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('id_jadwal')->constrained('jadwal')->cascadeOnDelete();
            $table->unsignedInteger('jumlah'); // jumlah kursi yang dipesan
            $table->unsignedInteger('total_harga');
            $table->date('tanggal_pesan');
            $table->string('status', 20)->default('dibayar'); // dibayar | dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
