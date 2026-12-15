<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Water Gun',
                'code' => 'TOYWG01',
                'category' => 'Water Games',
                'price' => 100,
                'stock_count' => 1000,
            ],
            [
                'name' => 'Word Puzzles',
                'code' => 'TOYWPZ01',
                'category' => 'Puzzles',
                'price' => 200,
                'stock_count' => 200,
            ],
            [
                'name' => 'Basket Ball',
                'code' => 'TOYBB01',
                'category' => 'Outdoor Toys',
                'price' => 2000,
                'stock_count' => 500,
            ],
        ];

        foreach ($data as $item) {
            DB::table('penjualan')->updateOrInsert(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
