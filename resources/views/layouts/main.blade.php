<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CRUD - @yield('games', 'Jogos')</title>
</head>

<body>
    <header>
        <h1>Meus Jogos</h1>
        <nav>
            <ul>
                <li><a href="{{ route('games.index') }}">Início</a></li>
                <li><a href="{{ route('games.create') }}">Cadastrar</a></li>
            </ul>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>
