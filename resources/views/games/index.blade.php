@extends('layouts.main')

@section('games', 'Meus Jogos')

@section('content')
    @foreach ($games as $game)
        <div class="game-card">
            <div class="game-header">
                <h2>{{ $game->name }}</h2>
                <span class="rating">
                    @for ($i = 0; $i < $game->rating; $i++)
                        ⭐
                    @endfor
                    @for ($i = 0; $i < 5 - $game->rating; $i++)
                        ☆
                    @endfor
                </span>
            </div>

            <div class="game-body">
                <p><strong>Genre:</strong> {{ $game->genre }}</p>
                <p><strong>Release Date:</strong> {{ $game->release_date }}</p>

                <br>

                <p><strong>Description:</strong> {{ $game->description }}</p>
            </div>

            <div class="game-footer">
                <a href="{{ route('games.edit', $game) }}">edit</a>
                <form action="{{ route('games.destroy', $game) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
        <br>
        <hr>
    @endforeach
@endsection
