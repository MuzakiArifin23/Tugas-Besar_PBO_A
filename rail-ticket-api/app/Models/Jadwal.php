<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'kode_jadwal', 'nama_kereta', 'stasiun_asal', 'stasiun_tujuan',
        'tanggal', 'jam_berangkat', 'jam_tiba', 'kelas', 'harga', 'kursi_tersedia',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'harga' => 'integer',
        'kursi_tersedia' => 'integer',
    ];

    // Satu jadwal bisa punya banyak riwayat pemesanan
    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'id_jadwal');
    }
}
