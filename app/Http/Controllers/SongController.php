<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;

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

        // Stap 1: nieuw Song object
        $song = new Song();

        // Stap 2: properties vullen (links = kolomnaam, rechts = formulierveld)
        $song->song_name    = $validated['name'];
        $song->author       = $validated['artist'];
        $song->release_year = $validated['year'];

        // Stap 3: opslaan in de database
        $song->save();

        // Terug naar het formulier met een melding
        return to_route('songs.create')->with('success', 'Single toegevoegd!');
    }
    public function delete($id)
    {
        // Song ophalen via het id
        $song = Song::find($id);

        // Bestaat de song? Dan verwijderen
        if ($song) {
            $song->delete();
        }

        // Terug naar de library
        return to_route('library')->with('success', 'Single verwijderd!');
    }
}
