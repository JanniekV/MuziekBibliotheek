@extends('layouts.master')

@section('title', 'Single bewerken')

@section('content')
    <h1>Single bewerken</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('UpdateSong') }}" method="POST">
        @csrf

        {{--verborgen veld met het id --}}
        <input type="hidden" name="id" value="{{ $song->id }}">

        {{--velden vullen met de huidige data --}}
        <div>
            <label for="name">Naam van de single</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $song->song_name) }}">
        </div>

        <div>
            <label for="artist">Artiest of band</label>
            <input type="text" id="artist" name="artist"
                   value="{{ old('artist', $song->author) }}">
        </div>

        <div>
            <label for="year">Releasejaar</label>
            <input type="number" id="year" name="year"
                   value="{{ old('year', $song->release_year) }}">
        </div>

        <button type="submit">Opslaan</button>
    </form>
@endsection