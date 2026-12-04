<?php
namespace App\Http\Controllers;

use App\Models\{Customer, Order, OrderItem, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['customer', 'items.product.game'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('order_date')->latest('id')->paginate(10)->withQueryString();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create', [
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'products' => Product::with('game')->orderBy('game_id')->orderBy('price')->get()->groupBy('game.name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date|before_or_equal:today',
            'quantities' => 'required|array',
            'quantities.*' => 'nullable|integer|min:0|max:100',
        ]);

        // Ambil hanya produk yang jumlahnya > 0
        $qty = collect($data['quantities'])->filter(fn ($q) => (int) $q > 0);
        $products = Product::whereIn('id', $qty->keys())->get();
        if ($qty->isEmpty() || $products->count() !== $qty->count())
            return back()->withInput()->withErrors(['quantities' => 'Isi jumlah minimal satu produk yang valid.']);

        DB::transaction(function () use ($data, $qty, $products) {
            $order = Order::create([
                'code' => 'ORD-' . str_pad((Order::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => $data['customer_id'], 'order_date' => $data['order_date'], 'status' => 'Menunggu',
            ]);
            foreach ($products as $p)
                OrderItem::create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => (int) $qty[$p->id], 'price' => $p->price]);
        });
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->validate(['status' => 'required|in:' . implode(',', Order::STATUSES)]));
        return back()->with('success', "Status {$order->code} menjadi {$order->status}.");
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Pesanan dihapus.');
    }
}
