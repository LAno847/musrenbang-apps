<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usulan>
 */
class UsulanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => rand(2,1000),
            'kecamatan_id' => rand(1, 3),
            'kelurahan_id' => rand(1, 10),
            'fullname' => $this->faker->name(),
            'judul' => $this->faker->sentence(),
            'phone' => $this->faker->phoneNumber(),
            'rt' => $this->faker->randomNumber(2),
            'rw' => $this->faker->randomNumber(2),
            'description' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(['Infrastruktur', 'Pemberdayaan']),
            'file' => $this->faker->imageUrl(),
            'status' => $this->faker->randomElement(['Diajukan', 'Disetujui Desa / Kelurahan', 'Disetujui Kecamatan', 'Disetujui Kota', 'Ditolak']),
            'created_at' => $this->faker->dateTimeThisYear(),
            'updated_at' => $this->faker->dateTimeThisYear(),
        ];
    }
}
