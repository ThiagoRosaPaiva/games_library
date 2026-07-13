@extends('layouts.main')

@section('title', 'Meus Jogos')

@section('content')
    @foreach ($games as $game)
        {{ $game->name }} <br>
    @endforeach
@endsection
