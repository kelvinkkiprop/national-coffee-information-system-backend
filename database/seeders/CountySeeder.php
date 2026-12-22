<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\Others\County;

class CountySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $items = [
           ["id"=> 1, "region_id"=>1, "abbreviation"=>"MSA", "name"=>"Mombasa", "created_at"=>now()],
           ["id"=> 2, "region_id"=>1, "abbreviation"=>"KWL", "name"=>"Kwale", "created_at"=>now()],
           ["id"=> 3, "region_id"=>1, "abbreviation"=>"KLF", "name"=>"Kilifi", "created_at"=>now()],
           ["id"=> 4, "region_id"=>1, "abbreviation"=>"TNR", "name"=>"Tana River", "created_at"=>now()],
           ["id"=> 5, "region_id"=>1, "abbreviation"=>"LMU", "name"=>"Lamu", "created_at"=>now()],
           ["id"=> 6, "region_id"=>1, "abbreviation"=>"TTV", "name"=>"Taita Taveta", "created_at"=>now()],
           ["id"=> 7, "region_id"=>2, "abbreviation"=>"GRS", "name"=>"Garissa", "created_at"=>now()],
           ["id"=> 8, "region_id"=>2, "abbreviation"=>"WJR", "name"=>"Wajir", "created_at"=>now()],
           ["id"=> 9, "region_id"=>2, "abbreviation"=>"MND", "name"=>"Mandera" , "created_at"=>now()],
           ["id"=>10, "region_id"=>3, "abbreviation"=>"MRS", "name"=>"Marsabit", "created_at"=>now()],
           ["id"=>11, "region_id"=>3, "abbreviation"=>"ISL", "name"=>"Isiolo", "created_at"=>now()],
           ["id"=>12, "region_id"=>3, "abbreviation"=>"MRU", "name"=>"Meru", "created_at"=>now()],
           ["id"=>13, "region_id"=>3, "abbreviation"=>"THN", "name"=>"Tharaka Nithi", "created_at"=>now()],
           ["id"=>14, "region_id"=>3, "abbreviation"=>"EMB", "name"=>"Embu", "created_at"=>now()],
           ["id"=>15, "region_id"=>3, "abbreviation"=>"KTI", "name"=>"Kitui", "created_at"=>now()],
           ["id"=>16, "region_id"=>3, "abbreviation"=>"MCK", "name"=>"Machakos", "created_at"=>now()],
           ["id"=>17, "region_id"=>3, "abbreviation"=>"MKN", "name"=>"Makueni", "created_at"=>now()],
           ["id"=>18, "region_id"=>4, "abbreviation"=>"NYD", "name"=>"Nyandarua", "created_at"=>now()],
           ["id"=>19, "region_id"=>4, "abbreviation"=>"NYR", "name"=>"Nyeri", "created_at"=>now()],
           ["id"=>20, "region_id"=>4, "abbreviation"=>"KRG", "name"=>"Kirinyaga", "created_at"=>now()],
           ["id"=>21, "region_id"=>4, "abbreviation"=>"MUR", "name"=>"Murang'a", "created_at"=>now()],
           ["id"=>22, "region_id"=>4, "abbreviation"=>"KMB", "name"=>"Kiambu", "created_at"=>now()],
           ["id"=>23, "region_id"=>5, "abbreviation"=>"TRK", "name"=>"Turkana", "created_at"=>now()],
           ["id"=>24, "region_id"=>5, "abbreviation"=>"WPK", "name"=>"West Pokot", "created_at"=>now()],
           ["id"=>25, "region_id"=>5, "abbreviation"=>"SMB", "name"=>"Samburu", "created_at"=>now()],
           ["id"=>26, "region_id"=>5, "abbreviation"=>"TNZ", "name"=>"Trans Nzoia", "created_at"=>now()],
           ["id"=>27, "region_id"=>5, "abbreviation"=>"UGS", "name"=>"Uasin Gishu", "created_at"=>now()],
           ["id"=>28, "region_id"=>5, "abbreviation"=>"EGM", "name"=>"Elgeyo-Marakwet", "created_at"=>now()],
           ["id"=>29, "region_id"=>5, "abbreviation"=>"NND", "name"=>"Nandi", "created_at"=>now()],
           ["id"=>30, "region_id"=>5, "abbreviation"=>"BRG", "name"=>"Baringo", "created_at"=>now()],
           ["id"=>31, "region_id"=>5, "abbreviation"=>"LKP", "name"=>"Laikipia", "created_at"=>now()],
           ["id"=>32, "region_id"=>5, "abbreviation"=>"NKR", "name"=>"Nakuru", "created_at"=>now()],
           ["id"=>33, "region_id"=>5, "abbreviation"=>"NRK", "name"=>"Narok", "created_at"=>now()],
           ["id"=>34, "region_id"=>5, "abbreviation"=>"KJD", "name"=>"Kajiado", "created_at"=>now()],
           ["id"=>35, "region_id"=>5, "abbreviation"=>"KRC", "name"=>"Kericho", "created_at"=>now()],
           ["id"=>36, "region_id"=>5, "abbreviation"=>"BMT", "name"=>"Bomet", "created_at"=>now()],
           ["id"=>37, "region_id"=>6, "abbreviation"=>"KKM", "name"=>"Kakamega", "created_at"=>now()],
           ["id"=>38, "region_id"=>6, "abbreviation"=>"VHG", "name"=>"Vihiga", "created_at"=>now()],
           ["id"=>39, "region_id"=>6, "abbreviation"=>"BGM", "name"=>"Bungoma", "created_at"=>now()],
           ["id"=>40, "region_id"=>6, "abbreviation"=>"BSA", "name"=>"Busia", "created_at"=>now()],
           ["id"=>41, "region_id"=>7, "abbreviation"=>"SIA", "name"=>"Siaya", "created_at"=>now()],
           ["id"=>42, "region_id"=>7, "abbreviation"=>"KSM", "name"=>"Kisumu", "created_at"=>now()],
           ["id"=>43, "region_id"=>7, "abbreviation"=>"HBY", "name"=>"Homa Bay", "created_at"=>now()],
           ["id"=>44, "region_id"=>7, "abbreviation"=>"MGR", "name"=>"Migori", "created_at"=>now()],
           ["id"=>45, "region_id"=>7, "abbreviation"=>"KSI", "name"=>"Kisii", "created_at"=>now()],
           ["id"=>46, "region_id"=>7, "abbreviation"=>"NYM", "name"=>"Nyamira", "created_at"=>now()],
           ["id"=>47, "region_id"=>8, "abbreviation"=>"NBO", "name"=>"Nairobi", "created_at"=>now()]
        ];

        County::insert($items);
    }
}
