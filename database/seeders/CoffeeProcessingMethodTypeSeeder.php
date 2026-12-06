<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeProcessingSubType;

class CoffeeProcessingMethodTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            // CherryPulping
            ["id"=>1, "type_id"=>1, "name"=>"Wet Processing", "alias"=>null, "created_at"=>now()],

            // NaturalProcessing
            ["id"=>2, "type_id"=>2, "name"=>"Naturals", "alias"=>null, "created_at"=>now()],
            ["id"=>3, "type_id"=>2, "name"=>"Anaerobic", "alias"=>null, "created_at"=>now()],
            ["id"=>4, "type_id"=>2, "name"=>"Honey", "alias"=>null, "created_at"=>now()],
            ["id"=>5, "type_id"=>2, "name"=>"Carbonic Maceration", "alias"=>null, "created_at"=>now()],
            ["id"=>6, "type_id"=>2, "name"=>"Co-Ferment", "alias"=>null, "created_at"=>now()],
        ];
        CoffeeProcessingSubType::insert($items);
    }
}
