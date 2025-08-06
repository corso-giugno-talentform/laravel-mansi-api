<x-main>
    <h1>Lista generi Anime</h1>
    <ul>
        @foreach ($geners as $genre)
            <li><a href="{{ route('anime.genre', ['id' => $genre->mal_id]) }}">{{ $genre->name }} - TOT:
                    {{ $genre->count }}</a>
            </li>
        @endforeach
    </ul>
</x-main>
