<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SongController extends Controller
{
    public function show()
    {
        return view("songs");
    }

    // Toont het formulier
    public function create()
    {
        return view('songs.create');
    }

    // Haalt de gegevens uit de POST-request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|min:3|max:32',
            'artist' => 'required|min:6|max:32',
            'year'   => 'required|numeric',
        ], [
            'name.required' => 'Vul de naam van de single in.',
            'name.min'      => 'De naam van de single moet minimaal 3 tekens zijn.',
            'name.max'      => 'De naam van de single mag maximaal 32 tekens zijn.',
            'artist.required' => 'Vul de naam van de artiest in.',
            'artist.min'    => 'De naam van de artiest moet minimaal 6 tekens zijn.',
            'artist.max'    => 'De naam van de artiest mag maximaal 32 tekens zijn.',
        ]);

        // Komt de code hier, dan is alles geldig
        dd($validated);
    }
}
