<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AnimeController extends Controller
{
    public function index()
    {
        $genres = Http::get('https://api.jikan.moe/v4/genres/anime')->object();


        return view('anime.index', ['geners' => $genres->data]);
    }

    public function genre($id)
    {
        //https://api.jikan.moe/v4/anime?genres=14
        $movies = Http::get('https://api.jikan.moe/v4/anime?genres=' . $id)->object();
        return view('anime.movies', ['movies' => $movies->data]);
        // if (!empty($movies)) {
        //     return view('anime.movies', ['movies' => $movies->data]);
        // } else {
        //     abort(404);
        // }
    }
    public function detail($id)
    {
        $movie = Http::get('https://api.jikan.moe/v4/anime/' . $id)->json();

        return view('anime.detail', ['movie' => $movie['data']]);
    }
}
