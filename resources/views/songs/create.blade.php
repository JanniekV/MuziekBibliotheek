@extends('layouts.master')

@section('title', 'Nieuwe single')

@section('content')
<h1>Nieuwe single toevoegen</h1>

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="errors">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('songs.store') }}" method="POST">
    <!-- Doordat er laravel 13 gebruikt wordt is onderstaande eigenlijk niet nodig -->
    @csrf
    <div>
        <label for="name">Naam van de single</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
    </div>

    <div>
        <label for="artist">Artiest of band</label>
        <input type="text" id="artist" name="artist" value="{{ old('artist') }}">
    </div>

    <div>
        <label for="year">Releasejaar</label>
        <input type="number" id="year" name="year" min="1000" max="2100" value="{{ old('year') }}">
    </div>

    <button type="submit">Toevoegen</button>
</form>
@endsection