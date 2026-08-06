<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - @yield('games', 'Jogos')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <header class="bg-[#314455] shadow-lg">

        <div class="max-w-6xl mx-auto flex justify-between items-center py-5 px-8">

            <h1 class="text-3xl font-bold text-white tracking-wide">
                🎮 Meus Jogos
            </h1>

            <nav>
                <ul class="flex gap-8">
                    <li>
                        <a href="{{ route('games.index') }}"
                            class="text-white hover:text-[#97AABD] transition duration-200">
                            Início
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('games.create') }}"
                            class="bg-[#97AABD] text-[#314455] px-4 py-2 rounded-lg font-semibold hover:bg-white transition">
                            Cadastrar
                        </a>
                    </li>
                </ul>
            </nav>

        </div>

    </header>

    @if (session('success'))
        <div class="max-w-7xl mx-auto mt-6 px-6">
            <div
                class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700 shadow-sm">

                <span class="text-xl">✅</span>

                <p class="font-medium">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    @endif

    <main class="max-w-6xl mx-auto py-10 px-6">

        @yield('content')

    </main>

</body>

</html>
