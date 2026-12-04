<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Product;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Mobile Legends' => ['Diamonds', [['86 Diamonds', 20000], ['172 Diamonds', 40000], ['344 Diamonds', 80000]]],
            'Free Fire'      => ['Diamonds', [['70 Diamonds', 10000], ['140 Diamonds', 20000], ['355 Diamonds', 50000]]],
            'PUBG Mobile'    => ['UC',       [['60 UC', 15000], ['325 UC', 75000], ['660 UC', 150000]]],
            'Valorant'       => ['VP',       [['475 VP', 59000], ['1000 VP', 119000], ['2050 VP', 239000]]],
        ];

        foreach ($catalog as $name => [$currency, $items]) {
            $game = Game::create(['name' => $name, 'currency_name' => $currency]);
            foreach ($items as [$item, $price]) {
                Product::create(['game_id' => $game->id, 'name' => $item, 'price' => $price]);
            }
        }
    }
}
