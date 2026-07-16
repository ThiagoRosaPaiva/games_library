@extends('layouts.main')

@section('games', 'Cadastrar um Jogo')

@section('content')
    <form action="{{ route('games.store') }}" method="post">
        @csrf
        <label for="name">Nome</label><br>
        <input type="text" id="name" name="name"><br>

        <label for="genre">Gênero</label><br>
        <input type="text" id="genre" name="genre"><br>

        <label for="description">Descrição</label><br>
        <input type="text" id="description" name="description"><br>

        <label for="releaseDate">Data de Lançamento</label><br>
        <input type="date" id="releaseDate" name="release_date"><br>

        <label for="rating">Nota</label><br>
        <input type="text" id="rating" name="rating" placeholder="1 a 5">

        <input type="submit" value="Cadastrar">
    </form>
@endsection
