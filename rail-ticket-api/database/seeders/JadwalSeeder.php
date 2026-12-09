<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        Jadwal::firstOrCreate(
            ['kode_jadwal' => 'JDW-001'],
            [
                'nama_kereta' => 'Bengawan',
                'stasiun_asal' => 'Pasar Senen',
                'stasiun_tujuan' => 'Solo Balapan',
                'tanggal' => now()->addDay()->toDateString(),
                'jam_berangkat' => '06:00',
                'jam_tiba' => '14:10',
                'kelas' => 'Ekonomi',
                'harga' => 180000,
                'kursi_tersedia' => 55,
            ]
        );

        Jadwal::factory(10)->create();
    }
}
