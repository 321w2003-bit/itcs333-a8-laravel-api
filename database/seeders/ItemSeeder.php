<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 50],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 100],
            ['name' => 'USB Drive', 'price' => 7.00, 'stock' => 30],
            ['name' => 'Headphones', 'price' => 15.99, 'stock' => 20],
            ['name' => 'Web Development Book', 'price' => 12.50, 'stock' => 15],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
