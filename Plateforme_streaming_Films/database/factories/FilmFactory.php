<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'date_sortie' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'duree' => $this->faker->numberBetween(60, 180),
            'classification_age' => $this->faker->numberBetween(0, 18),
            'poster' => $this->faker->imageUrl(200, 300, 'movies'),
            'video' => $this->faker->url(),
            'status' => $this->faker->randomElement(['published', 'draft']),
        ];
    }
}
