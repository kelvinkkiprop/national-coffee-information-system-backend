<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Settings\MillingType;

class MillingTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"Straight", "alias"=>"Straight", "created_at"=>now()],
            ["id"=>2, "name"=>"Bulk", "alias"=>"Bulking", "created_at"=>now()],
        ];
        MillingType::insert($items);
    }
}
