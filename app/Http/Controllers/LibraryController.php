<?php

namespace App\Http\Controllers;
use App\Models\Song;   

use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function show()
    {
        // Stap 2: alle songs ophalen
        $data = Song::all();

        // Stap 3: meegeven aan de view onder de key "songs"
        return view('library', ['songs' => $data]);
    }
}
