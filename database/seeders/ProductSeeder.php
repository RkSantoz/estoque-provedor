<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            'Conector RJ 45',
            'Conector SC APC',
            'CABO 2 PARES',
            'CABO 4 PARES',
            'ONU',
            'ONT',
            'Fibra drop',
            'Fibra 4 vias',
            'Splitter 1x2',
            'Splitter 1x4',
            'Splitter 1x8',
            'CTO',
        ];

        foreach ($products as $name) {
            Product::create([
                'name' => $name,
                'unit' => 'un',
                'min_stock' => 10,
                'ideal_stock' => 30,
            ]);
        }
    }
}