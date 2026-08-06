<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::all();

        return view('games.index', compact('games'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGameRequest $request)
    {
        $game = new Game();

        $game->name = $request->name;
        $game->genre = $request->genre;
        $game->description = $request->description;
        $game->release_date = $request->release_date;
        $game->rating = $request->rating;

        $game->save();

        return redirect()->route('games.index')->with('success', 'Jogo cadastrado com sucesso');
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGameRequest $request, Game $game)
    {
        $game->name = $request->name;
        $game->genre = $request->genre;
        $game->description = $request->description;
        $game->release_date = $request->release_date;
        $game->rating = $request->rating;

        $game->save();

        return redirect()->route('games.index')->with('success', 'Jogo Atualizado com successo');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('games.index')->with('success', 'Jogo excluído com sucesso');
    }
}
