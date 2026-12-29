<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films=[
            [
                'titre' => 'Inception',
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'date_sortie' => '2010-07-16',
                'duree' => 148,
                'classification_age' => 13,
                'poster' => 'https://example.com/inception.jpg',
                'video' => 'https://example.com/inception.mp4',
                'status' => 'published',
            ],
            [
                'titre' => 'The Matrix',
                'description' => 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.',
                'date_sortie' => '1999-03-31',
                'duree' => 136,
                'classification_age' => 15,
                'poster' => 'https://example.com/matrix.jpg',
                'video' => 'https://example.com/matrix.mp4',
                'status' => 'published',
            ],
        ];
        foreach ($films as $film) {
            Film::query()->updateOrCreate($film);
        }
    }
}
