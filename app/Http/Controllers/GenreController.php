<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends Controller
{
    public function genre_index(){
        $genres = Genre::all();
        return view('ManageGenre.ManageGenre_home', compact('genres'));
    }

    public function genre_detail($id) {
        $genre = Genre::findOrFail($id);
        return view('ManageGenre.ManageGenre_detail', compact('genre'));
    }
}
