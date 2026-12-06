<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeProcessingType;

class CoffeeProcessingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"Cherry Pulping", "alias"=>null, "created_at"=>now()],
            ["id"=>2, "name"=>"Natural and Specialty", "alias"=>null, "created_at"=>now()],
        ];
        CoffeeProcessingType::insert($items);
    }
}
