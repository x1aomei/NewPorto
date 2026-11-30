<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'major' => 'Rekayasa Perangkat Lunak',
            'tagline' => fake()->sentence(),
            'bio' => fake()->paragraph(),
            'education' => ['SMK Assalaam Bandung'],
        ];
    }
}
