<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FilmService;

class FilmController extends Controller
{
    public function __construct()
    {
       private readonly FilmService $filmService;
    }   

    public function index()
        {
            $films = $this->filmService->listPublishedFilms();

            return view('films.index', compact('films'));
        }

    public function show($id)
        {
            $film = $this->filmService->getPublishedFilmOrFail($id);

            return view('films.show', compact('film'));
        }
}
