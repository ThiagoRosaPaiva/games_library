@extends('layouts.main')

@section('games', 'Meus Jogos')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

        @foreach ($games as $game)
            <div
                class="bg-white rounded-2xl overflow-hidden border border-transparent shadow-md transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:border-[#97AABD]">

                <div class="bg-[#314455] px-6 py-5">

                    <div class="flex justify-between items-center">

                        <h2 class="text-xl font-bold text-white">
                            {{ $game->name }}
                        </h2>

                        <span class="text-yellow-300 font-semibold">
                            @for ($i = 0; $i < $game->rating; $i++)
                                ⭐
                            @endfor

                            @for ($i = 0; $i < 5 - $game->rating; $i++)
                                ☆
                            @endfor
                        </span>

                    </div>

                </div>

                <div class="p-6 flex flex-col gap-4">

                    <div>
                        <p class="text-sm font-semibold text-[#314455]">🎮 Gênero</p>
                        <p class="text-gray-600">{{ $game->genre }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#314455]">📅 Lançamento</p>
                        <p class="text-gray-600">{{ $game->release_date }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#314455]">📝 Descrição</p>
                        <p class="text-gray-600 leading-7">
                            {{ \Illuminate\Support\Str::limit($game->description, 100) }}
                        </p>
                    </div>

                </div>

                <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">

                    <div class="flex justify-between items-center">

                        <a href="{{ route('games.show', $game) }}"
                            class="font-semibold text-[#314455] hover:text-[#9E5A63] transition">

                            Ver detalhes

                        </a>

                        <div class="flex gap-3">

                            <a href="{{ route('games.edit', $game) }}"
                                class="px-4 py-2 rounded-lg bg-[#97AABD] text-[#314455] font-semibold hover:bg-[#314455] hover:text-white transition">

                                Editar

                            </a>

                            <form action="{{ route('games.destroy', $game) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este jogo?')"
                                    class="px-4 py-2 rounded-lg bg-[#C96567] text-white font-semibold hover:bg-[#9E5A63] transition">

                                    Excluir

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>
        @endforeach

    </div>
@endsection
