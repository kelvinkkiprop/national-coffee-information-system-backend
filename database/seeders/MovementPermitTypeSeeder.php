<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Settings\MovementPermitType;

class MovementPermitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            // 1.CoffeeBoard
            ["id"=>1, "issuing_body_id"=>1, "name"=>"Movement Permit (Import)", "alias"=>null, "index_number_prefix"=>"IM/MP"],
            ["id"=>2, "issuing_body_id"=>1, "name"=>"Movement Permit (Export)", "alias"=>null, "index_number_prefix"=>"EX/MP"],
            ["id"=>3, "issuing_body_id"=>1, "name"=>"Movement Permit (Local)", "alias"=>null, "index_number_prefix"=>"L/MP"],
            // 2.CountyGovernment
            ["id"=>4, "issuing_body_id"=>2, "name"=>"Movement Permit (Parchment/Buni)", "alias"=>null, "index_number_prefix"=>"P/MP"],
            ["id"=>5, "issuing_body_id"=>2, "name"=>"Movement Permit (Clean Coffee)", "alias"=>null, "index_number_prefix"=>"C/MP"],
        ];
        MovementPermitType::insert($items);
    }
}
