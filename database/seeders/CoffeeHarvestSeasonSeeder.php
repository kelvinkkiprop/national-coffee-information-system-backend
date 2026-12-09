<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeHarvestSeason;

class CoffeeHarvestSeasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"Main Crop", "alias"=>"October-December"],
            ["id"=>2, "name"=>"Late/Fly Crop", "alias"=>"April- July"],
            ["id"=>3, "name"=>"Other", "alias"=>"Off-Season"],
        ];
        CoffeeHarvestSeason::insert($items);
    }
}
