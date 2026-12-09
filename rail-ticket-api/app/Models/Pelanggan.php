<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = ['kode_pelanggan', 'nama_pelanggan', 'no_hp'];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'id_pelanggan');
    }
}
