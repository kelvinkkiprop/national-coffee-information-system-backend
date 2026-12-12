<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use Illuminate\Support\Str;
use App\Models\Main\Farmer;

class FarmerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            [ "id"=>Str::uuid(), "name"=>"Farmer I", "id_number"=>"1234", "grower_code"=>"01", "created_at"=>now()],
            [ "id"=>Str::uuid(), "name"=>"Farmer II", "id_number"=>"6789", "grower_code"=>"02", "created_at"=>now()],
        ];
        Farmer::insert($items);
    }
}
