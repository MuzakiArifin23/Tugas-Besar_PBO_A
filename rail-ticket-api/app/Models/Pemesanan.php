<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = ['id_pelanggan', 'id_jadwal', 'jumlah', 'total_harga', 'tanggal_pesan', 'status'];

    protected $casts = [
        'jumlah' => 'integer',
        'total_harga' => 'integer',
        'tanggal_pesan' => 'date:Y-m-d',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }
}
