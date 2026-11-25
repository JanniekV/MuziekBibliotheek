@extends('layouts.master')

@section('title', 'Library')

@section('content')
<h1>Library</h1>

@if ($songs->isEmpty())
<p>Er staan nog geen singles in de bibliotheek.</p>
@else
@if (session('success'))
<div class="success">{{ session('success') }}</div>
@endif
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Single</th>
            <th>Artiest</th>
            <th>Jaar</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($songs as $song)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $song->song_name }}</td>
            <td>{{ $song->author }}</td>
            <td>{{ $song->release_year }}</td>
            <td>
                <a href="{{ route('UpdateSongForm', ['id' => $song->id]) }}">Bewerken</a>
                |
                <a href="{{ route('DeleteSong', ['id' => $song->id]) }}"
                    onclick="return confirm('Weet je zeker dat je deze single wilt verwijderen?')">
                    Verwijderen
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection