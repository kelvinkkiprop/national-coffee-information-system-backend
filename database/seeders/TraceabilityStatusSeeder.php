<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\TraceabilityStatus;

class TraceabilityStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // Default
        // $items = [
        //     // 1.Aggregation
        //     ["id"=> 1, "stage_id"=>1, "name"=>"Initiated", "alias"=>"Initiate", "created_at"=>now()],
        //     ["id"=> 2, "stage_id"=>1, "name"=>"Completed", "alias"=>"Complete", "created_at"=>now()],
        //     // 2.Processing
        //     ["id"=> 3, "stage_id"=>2, "name"=>"Scheduled", "alias"=>"Schedule", "created_at"=>now()],
        //     ["id"=> 4, "stage_id"=>2, "name"=>"Completed", "alias"=>"Complete", "created_at"=>now()],
        //     // 3.Milling
        //     ["id"=> 5, "stage_id"=>3, "name"=>"Scheduled", "alias"=>"Schedule", "created_at"=>now()],
        //     ["id"=> 6, "stage_id"=>3, "name"=>"Completed", "alias"=>"Complete", "created_at"=>now()],
        //     // 4.Warehousing
        //     ["id"=> 7, "stage_id"=>4, "name"=>"Scheduled", "alias"=>"Schedule", "created_at"=>now()],
        //     ["id"=> 8, "stage_id"=>4, "name"=>"Delivered", "alias"=>"Deliver", "created_at"=>now()],
        //     ["id"=> 9, "stage_id"=>4, "name"=>"Received", "alias"=>"Receive", "created_at"=>now()],
        //     // 5.Dispatch
        //     ["id"=>10, "stage_id"=>5, "name"=>"Pending", "alias"=>"Dispatch", "created_at"=>now()],
        //     ["id"=>11, "stage_id"=>5, "name"=>"Dispatched", "alias"=>"Dispatched", "created_at"=>now()],
        // ];

        // Default
        $items = [
            // 1.Aggregation
            ["id"=>1, "stage_id"=>1, "name"=>"Aggregated", "alias"=>"Aggregation", "created_at"=>now()],
            // 2.Processing
            ["id"=>2, "stage_id"=>2, "name"=>"Processing", "alias"=>"Processing", "created_at"=>now()],
            // 3.Milling
            ["id"=>3, "stage_id"=>3, "name"=>"Milling Scheduled", "alias"=>"Milling Scheduling", "created_at"=>now()],
            ["id"=>4, "stage_id"=>3, "name"=>"Milled", "alias"=>"Milling", "created_at"=>now()],
            // 4.Warehousing
            ["id"=>5, "stage_id"=>4, "name"=>"Warehousing Scheduled ", "alias"=>"Warehousing Scheduling", "created_at"=>now()],
            ["id"=>6, "stage_id"=>4, "name"=>"Warehouse Delivered", "alias"=>"Warehousing Delivering", "created_at"=>now()],
            ["id"=>7, "stage_id"=>4, "name"=>"Warehoused", "alias"=>"Warehoused", "created_at"=>now()],
            // 5.Dispatch
            ["id"=>8, "stage_id"=>5, "name"=>"Dispatched", "alias"=>"Dispatched", "created_at"=>now()],
        ];
        TraceabilityStatus::insert($items);
    }
}
