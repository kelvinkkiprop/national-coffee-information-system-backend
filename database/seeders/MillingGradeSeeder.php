<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Settings\MillingGrade;

class MillingGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=>1, "name"=>"AA", "alias"=>null, "created_at"=>now()],
            ["id"=>2, "name"=>"AB", "alias"=>null, "created_at"=>now()],
            ["id"=>3, "name"=>"PB", "alias"=>null, "created_at"=>now()],
            ["id"=>4, "name"=>"MH", "alias"=>null, "created_at"=>now()],
            ["id"=>5, "name"=>"ML", "alias"=>null, "created_at"=>now()],
            ["id"=>6, "name"=>"NH", "alias"=>null, "created_at"=>now()],
            ["id"=>7, "name"=>"NL", "alias"=>null, "created_at"=>now()],
            ["id"=>8, "name"=>"RH", "alias"=>null, "created_at"=>now()],
            ["id"=>9, "name"=>"NL", "alias"=>null, "created_at"=>now()],
        ];
        MillingGrade::insert($items);
    }
}
