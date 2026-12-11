<?php

namespace Database\Factories;

use App\Models\Bunny;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bunny>
 */
class BunnyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'breed' => fake()->randomElement([
                'Holland Lop',
                'Netherland Dwarf',
                'Rex',
                'Lionhead',
                'Anggora',
                'Dutch',
            ]),
            'age' => fake()->randomElement(['8 bulan', '1 tahun', '2 tahun', '3 tahun', '4 tahun']),
            'gender' => fake()->randomElement(Bunny::GENDERS),
            'description' => fake()->paragraph(2),
            'image_path' => 'bunnies/'.fake()->uuid().'.jpg',
            'created_by' => User::factory(),
        ];
    }
}
