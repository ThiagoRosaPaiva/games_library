@extends('layouts.main')

@section('games', 'Editar o jogo')

@section('content')
    <form action="{{ route('games.update', $game) }}" method="post">
        @csrf

        @method('PUT')
        <label for="name">Nome</label><br>
        <input type="text" id="name" name="name" value="{{ $game->name }}"><br>

        <label for="genre">Gênero</label><br>
        <input type="text" id="genre" name="genre" value="{{ $game->genre }}"><br>

        <label for="description">Descrição</label><br>
        <input type="text" id="description" name="description" value="{{ $game->description }}"><br>

        <label for="releaseDate">Data de Lançamento</label><br>
        <input type="date" id="releaseDate" name="release_date" value="{{ $game->release_date }}"><br>

        <label for="rating">Nota</label><br>
        <input type="text" id="rating" name="rating" value="{{ $game->rating }}">

        <input type="submit" value="Atualizar">
    </form>
@endsection
