<x-main>
    <h1>Lista Anime dettaglio</h1>
    <ul>
        @foreach ($movies as $movie)
            <li><a href="{{ route('anime.detail', ['id' => $movie->mal_id]) }}">{{ $movie->title }}</a>
            </li>
        @endforeach
    </ul>
</x-main>
