<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\TraceabilityStage;

class TraceabilityStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // -BKG
        // Default
        $items = [
            ["id"=>1, "name"=>"Aggregation", "alias"=>"Aggregated", "created_at"=>now()],
            ["id"=>2, "name"=>"Processing", "alias"=>"Processed", "created_at"=>now()],
            ["id"=>3, "name"=>"Milling", "alias"=>"Milled", "created_at"=>now()],
            ["id"=>4, "name"=>"Warehousing", "alias"=>"Warehoused", "created_at"=>now()],
            ["id"=>5, "name"=>"Dispatch", "alias"=>"Dispatched", "created_at"=>now()],
        ];
        TraceabilityStage::insert($items);
    }
}
