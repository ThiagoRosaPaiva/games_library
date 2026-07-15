@extends('layouts.main')

@section('title', 'Meus Jogos')

@section('content')
    @foreach ($games as $game)
        {{ $game->name }} <a href="{{ route('games.edit', $game) }}">edit</a> <br>
    @endforeach
@endsection
