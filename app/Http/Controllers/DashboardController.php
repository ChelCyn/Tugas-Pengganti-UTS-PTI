<?php
namespace App\Http\Controllers;

use App\Models\{Customer, Game, Order, Product};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $revenue = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'Selesai')
            ->sum(DB::raw('order_items.price * order_items.quantity'));

        return view('dashboard', [
            'stats' => ['Game' => Game::count(), 'Produk' => Product::count(), 'Pelanggan' => Customer::count(), 'Pesanan' => Order::count()],
            'revenue' => (int) $revenue,
            'latest' => Order::with(['customer', 'items'])->latest('order_date')->latest('id')->take(5)->get(),
        ]);
    }
}
