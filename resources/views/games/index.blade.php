@extends('layouts.main')

@section('games', 'Meus Jogos')

@section('content')
    @foreach ($games as $game)
        <div class="game-card">
            <div class="game-header">
                <h2>{{ $game->name }}</h2>
                <span>{{ $game->rating }}</span>
            </div>

            <div class="game-body">
                <p>Genre: {{ $game->genre }}</p>
                <p>Release Date:{{ $game->release_date }}</p>

                <br>

                <p>Description: {{ $game->description }}</p>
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
