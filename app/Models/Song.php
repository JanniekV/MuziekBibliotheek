<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    // Stap 2: koppel het model aan de tabel "songs"
    protected $table = 'songs';

    // Stap 3: de primary key van de tabel
    protected $primaryKey = 'id';
}