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
            ["id"=>1, "name"=>"Aggregation", "alias"=>"Aggregated", "abbreviation"=>"AGG", "status_id"=>1, "created_at"=>now()],
            ["id"=>2, "name"=>"Processing Booking", "alias"=>"Booked for Processing", "abbreviation"=>"PRC", "status_id"=>1, "created_at"=>now()],
            ["id"=>3, "name"=>"Processing", "alias"=>"Processed", "abbreviation"=>"PRC", "status_id"=>2, "created_at"=>now()],
            ["id"=>4, "name"=>"Milling Booking", "alias"=>"Booked for Milling", "abbreviation"=>"MIL", "status_id"=>1, "created_at"=>now()],
            ["id"=>5, "name"=>"Milling", "alias"=>"Milled", "abbreviation"=>"MIL", "status_id"=>2, "created_at"=>now()],
            ["id"=>6, "name"=>"Warehousing Booking", "alias"=>"Booked for Warehousing", "abbreviation"=>"WH", "status_id"=>1, "created_at"=>now()],
            ["id"=>7, "name"=>"Warehousing", "alias"=>"Warehoused", "abbreviation"=>"WH", "status_id"=>2, "created_at"=>now()],
            ["id"=>8, "name"=>"Dispatch Booking", "alias"=>"Booked for Dispatch", "abbreviation"=>"DSP", "status_id"=>1, "created_at"=>now()],
            ["id"=>9, "name"=>"Dispatch/Export", "alias"=>"Dispatch/Export", "abbreviation"=>"DSP", "status_id"=>2, "created_at"=>now()],
        ];
        CoffeeOperationStage::insert($items);
    }
}
