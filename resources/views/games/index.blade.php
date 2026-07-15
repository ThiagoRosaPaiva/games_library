@extends('layouts.main')

@section('title', 'Meus Jogos')

@section('content')
    @foreach ($games as $game)
        {{ $game->name }} <a href="{{ route('games.edit', $game) }}">edit</a>

        <form action="{{ route('games.destroy', $game) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
        <br>
    @endforeach
@endsection
