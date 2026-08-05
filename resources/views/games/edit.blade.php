@extends('layouts.main')

@section('games', 'Editar o jogo')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">

        <div class="bg-[#314455] px-8 py-6">
            <h2 class="text-2xl font-bold text-white">✏️ Editar Jogo</h2>
            <p class="text-[#97AABD] mt-1">Atualize as informações do jogo.</p>
        </div>

        <form action="{{ route('games.update', $game) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block mb-2 font-semibold text-[#314455]">Nome</label>
                <input type="text" id="name" name="name" value="{{ old('name', $game->name) }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#97AABD] transition">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="genre" class="block mb-2 font-semibold text-[#314455]">Gênero</label>
                <input type="text" id="genre" name="genre" value="{{ old('genre', $game->genre) }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#97AABD] transition">

                @error('genre')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="description" class="block mb-2 font-semibold text-[#314455]">Descrição</label>
                <textarea id="description" name="description" rows="5"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-[#97AABD] transition">{{ old('description', $game->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="releaseDate" class="block mb-2 font-semibold text-[#314455]">Data de Lançamento</label>
                    <input type="date" id="releaseDate" name="release_date"
                        value="{{ old('release_date', $game->release_date) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#97AABD] transition">

                    @error('release_date')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="rating" class="block mb-2 font-semibold text-[#314455]">Nota</label>
                    <input type="number" id="rating" name="rating" min="1" max="5"
                        value="{{ old('rating', $game->rating) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#97AABD] transition">

                    @error('rating')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-4 pt-4">
                <a href="{{ route('games.index') }}"
                    class="px-6 py-3 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                    Cancelar
                </a>

                <button type="submit"
                    class="px-6 py-3 rounded-lg bg-[#314455] text-white font-semibold hover:bg-[#644E5B] transition">
                    Atualizar
                </button>
            </div>

        </form>

    </div>
@endsection
