<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeOperationStage;

class CoffeeOperationStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // -BKG
        // Default
        $items = [
            ["id"=>1, "name"=>"Aggregation", "alias"=>"Aggregated", "abbreviation"=>"AGG", "created_at"=>now()],
            ["id"=>2, "name"=>"Processing", "alias"=>"Processed", "abbreviation"=>"PRC", "created_at"=>now()],
            ["id"=>3, "name"=>"Milling", "alias"=>"Milled", "abbreviation"=>"MIL", "created_at"=>now()],
            ["id"=>4, "name"=>"Warehousing", "alias"=>"Warehoused", "abbreviation"=>"WH", "created_at"=>now()],
            ["id"=>5, "name"=>"Dispatch", "alias"=>"Dispatched", "abbreviation"=>"DSP", "created_at"=>now()],
        ];
        CoffeeOperationStage::insert($items);
    }
}
