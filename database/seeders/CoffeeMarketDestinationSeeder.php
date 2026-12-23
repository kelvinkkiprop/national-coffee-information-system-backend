<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeMarketDestination;

class CoffeeMarketDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            // 1.Auction
            ["id"=>1, "trading_method_id"=>1, "name"=>"Export"],
            ["id"=>2, "trading_method_id"=>1, "name"=>"Local Sale"],
            ["id"=>3, "trading_method_id"=>1, "name"=>"Value Addition"],
            // 2.DirectSale
            ["id"=>4, "trading_method_id"=>2, "name"=>"Export"],
            ["id"=>5, "trading_method_id"=>2, "name"=>"Value Addition"],
            // 3.InternationalExchange
            ["id"=>6, "trading_method_id"=>3, "name"=>"Export"],
            // 4.Other
            ["id"=>7, "trading_method_id"=>4, "name"=>"Export"],
            ["id"=>8, "trading_method_id"=>4, "name"=>"Local Sale"],
            ["id"=>9, "trading_method_id"=>4, "name"=>"Value Addition"],
        ];
        CoffeeMarketDestination::insert($items);
    }
}
