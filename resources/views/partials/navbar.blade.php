<nav class="navbar">
    <a href="{{ route('home') }}" class="logo">Muziekbibliotheek</a>

    <ul>
        <li>
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        </li>
        <li>
            <a href="{{ route('library') }}"
                class="{{ request()->routeIs('library') ? 'active' : '' }}">Library</a>
        </li>
        <li>
            <a href="{{ route('songs') }}"
                class="{{ request()->routeIs('songs') ? 'active' : '' }}">Songs</a>
        </li>
        <li>
            <a href="{{ route('songs.create') }}"
                class="{{ request()->routeIs('songs.create') ? 'active' : '' }}">Nieuwe single</a>
        </li>
    </ul>
</nav>