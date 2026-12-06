<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\Main\UserDealershipService;

class UserDealershipServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $item = User::where("email","dealer1@konza.go.ke")->first();
        // DynamicDealershipCategories-All
        $items = collect(range(1, 23))->map(fn($categoryId) => [
            'id' => Str::uuid(),
            'user_id' => $item->id,
            'dealer_registration_id' => null,
            'category_id' => $categoryId,
            'status_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();
        UserDealershipService::insert($items);
    }
}