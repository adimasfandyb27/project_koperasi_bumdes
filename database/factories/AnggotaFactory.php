<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Anggota>
 */
class AnggotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create('id_ID');
        return [
            'foto' => null,
            'nama' => fake()->name(),
            'nik' => fake()->unique()->numerify('################'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-60 years', '-18 years'),
            'no_hp' => '08' . fake()->numerify('##########'),
            'jenis_kelamin' => fake()->randomElement([
                'Laki-laki',
                'Perempuan'
            ]),
            'alamat' => fake()->address(),
            'status' => fake()->randomElement([0, 1]),
        ];
    }
}
