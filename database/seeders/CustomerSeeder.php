<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Andi Pratama', 'Budi Santoso', 'Citra Lestari', 'Dewi Anggraini', 'Eko Nugroho', 'Fitri Handayani', 'Gilang Ramadhan', 'Hana Putri'];

        foreach ($names as $name) {
            Customer::create([
                'name' => $name,
                'email' => Str::slug($name, '.') . '@gmail.com',
                'phone' => '0812' . rand(10000000, 99999999),
            ]);
        }
    }
}