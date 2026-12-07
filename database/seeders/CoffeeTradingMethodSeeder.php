<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeTradingMethod;

class CoffeeTradingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"Auction", "alias"=>"Auctioning"],
            ["id"=>2, "name"=>"Direct Sale", "alias"=>"Direct Sale"],
            ["id"=>3, "name"=>"Export", "alias"=>"Exporting"],
            ["id"=>4, "name"=>"Local Sale", "alias"=>"Local Sale"],
        ];
        CoffeeTradingMethod::insert($items);
    }
}
