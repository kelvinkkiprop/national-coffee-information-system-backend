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
            ["id"=>1, "name"=>"Auction", "abbreviation"=>"AUC"],
            ["id"=>2, "name"=>"Direct Sale", "abbreviation"=>"DIR"],
            ["id"=>3, "name"=>"International Exchange", "abbreviation"=>"INT"],
            ["id"=>4, "name"=>"Other", "abbreviation"=>"OTH"],
        ];
        CoffeeTradingMethod::insert($items);
    }
}
