<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    protected $model = Pelanggan::class;

    public function definition(): array
    {
        return [
            'kode_pelanggan' => $this->faker->unique()->numerify('PLG-####'),
            'nama_pelanggan' => $this->faker->name(),
            'no_hp' => $this->faker->numerify('08##########'),
        ];
    }
}
