<?php

namespace Database\Factories;

use App\Models\Jadwal;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalFactory extends Factory
{
    protected $model = Jadwal::class;

    public function definition(): array
    {
        $stasiun = $this->faker->randomElements(
            ['Gambir', 'Pasar Senen', 'Bandung', 'Yogyakarta', 'Solo Balapan', 'Semarang Tawang', 'Surabaya Gubeng', 'Malang'],
            2
        );

        $berangkat = $this->faker->numberBetween(5, 20);

        return [
            'kode_jadwal' => $this->faker->unique()->numerify('JDW-###'),
            'nama_kereta' => $this->faker->randomElement(['Argo Bromo Anggrek', 'Taksaka', 'Bengawan', 'Parahyangan', 'Gajayana']),
            'stasiun_asal' => $stasiun[0],
            'stasiun_tujuan' => $stasiun[1],
            'tanggal' => now()->addDays($this->faker->numberBetween(1, 14))->toDateString(),
            'jam_berangkat' => sprintf('%02d:00', $berangkat),
            'jam_tiba' => sprintf('%02d:30', min($berangkat + 5, 23)),
            'kelas' => $this->faker->randomElement(['Ekonomi', 'Bisnis', 'Eksekutif']),
            'harga' => $this->faker->numberBetween(5, 60) * 10000,
            'kursi_tersedia' => $this->faker->numberBetween(20, 80),
        ];
    }
}
