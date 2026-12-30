<?php

namespace App\Services;

use App\Models\Film;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FilmService
{
    public function listPublishedFilms(int $perPage = 9): LengthAwarePaginator
    {
        return Film::query()
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getPublishedFilmOrFail(int $id): Film
    {
        $film = Film::query()
            ->published()
            ->find($id);

        if ($film === null) {
            throw (new ModelNotFoundException())->setModel(Film::class, [$id]);
        }

        return $film;
    }
}