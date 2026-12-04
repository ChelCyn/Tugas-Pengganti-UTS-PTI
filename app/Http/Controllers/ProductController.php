<?php
namespace App\Http\Controllers;

use App\Models\{Game, Product};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('game')
            ->when($request->game_id, fn ($q, $id) => $q->where('game_id', $id))
            ->orderBy('game_id')->orderBy('price')->paginate(10)->withQueryString();
        return view('products.index', ['products' => $products, 'games' => Game::orderBy('name')->get()]);
    }

    public function create() { return view('products.form', ['product' => new Product, 'games' => Game::orderBy('name')->get()]); }

    public function store(Request $request)
    {
        Product::create($this->validated($request));
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product) { return view('products.form', ['product' => $product, 'games' => Game::orderBy('name')->get()]); }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));
        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists())
            return back()->withErrors('Produk ini sudah pernah dipesan sehingga tidak dapat dihapus.');
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'game_id' => 'required|exists:games,id',
            'name' => ['required', 'string', 'max:80', Rule::unique('products', 'name')->where('game_id', $request->game_id)->ignore($product)],
            'price' => 'required|integer|min:1000|max:10000000',
        ]);
    }
}
