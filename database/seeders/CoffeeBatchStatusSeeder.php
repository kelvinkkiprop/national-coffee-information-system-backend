<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeBatchStatus;

class CoffeeBatchStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"Booked", "alias"=>"Book"],
            ["id"=>2, "name"=>"Execute", "alias"=>"Executed"],
        ];
        CoffeeBatchStatus::insert($items);
    }
}
