<?php
namespace App\Http\Controllers;

use App\Models\{Game, OrderItem};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function index()
    {
        return view('games.index', ['games' => Game::withCount('products')->orderBy('name')->paginate(10)]);
    }

    public function create() { return view('games.form', ['game' => new Game]); }

    public function store(Request $request)
    {
        Game::create($this->validated($request));
        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game) { return view('games.form', compact('game')); }

    public function update(Request $request, Game $game)
    {
        $game->update($this->validated($request, $game));
        return redirect()->route('games.index')->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        // Game tidak boleh dihapus jika salah satu produknya sudah pernah dipesan
        if (OrderItem::whereIn('product_id', $game->products()->select('id'))->exists())
            return back()->withErrors('Game ini punya produk yang sudah pernah dipesan, tidak dapat dihapus.');
        $game->delete();   // produk milik game ikut terhapus (cascade)
        return redirect()->route('games.index')->with('success', 'Game dihapus.');
    }

    private function validated(Request $request, ?Game $game = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('games', 'name')->ignore($game)],
            'currency_name' => 'required|string|max:40',
        ]);
    }
}
