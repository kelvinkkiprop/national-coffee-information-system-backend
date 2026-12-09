<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\CoffeeMillingClass;

class CoffeeMillingClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
            ["id"=> 1, "name"=>"8-", "alias"=>null],
            ["id"=> 2, "name"=>"7-", "alias"=>null],
            ["id"=> 3, "name"=>"6-", "alias"=>null],
            ["id"=> 4, "name"=>"5-", "alias"=>null],
            ["id"=> 5, "name"=>"4-", "alias"=>null],
            ["id"=> 6, "name"=>"3-", "alias"=>null],
            ["id"=> 7, "name"=>"2-", "alias"=>null],
            ["id"=> 8, "name"=>"1-", "alias"=>null],
            ["id"=> 9, "name"=>"0", "alias"=>null],
            ["id"=>10, "name"=>"1+", "alias"=>null],
            ["id"=>11, "name"=>"2+", "alias"=>null],
            ["id"=>12, "name"=>"3+", "alias"=>null],
            ["id"=>13, "name"=>"4+", "alias"=>null],
            ["id"=>14, "name"=>"5+", "alias"=>null],
            ["id"=>15, "name"=>"6+", "alias"=>null],
            ["id"=>16, "name"=>"7+", "alias"=>null],
            ["id"=>17, "name"=>"8+", "alias"=>null],
        ];
        CoffeeMillingClass::insert($items);
    }
}
