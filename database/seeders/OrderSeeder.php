<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Harus dijalankan setelah GameSeeder dan CustomerSeeder.
     */
    public function run(): void
    {
        $products = Product::all();

        for ($i = 1; $i <= 15; $i++) {
            $order = Order::create([
                'code' => sprintf('ORD-%04d', $i),
                'customer_id' => Customer::inRandomOrder()->value('id'),
                'status' => Order::STATUSES[array_rand(Order::STATUSES)],
                'order_date' => now()->subDays(rand(0, 30))->toDateString(),
            ]);

            $product = $products->random();
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => rand(1, 3),
                'price' => $product->price,
            ]);
        }
    }
}
