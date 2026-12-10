<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// Add
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Main\DealerRegistration;
use App\Models\Main\UserDealershipService;

class UserDealershipServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default
        $user = User::where("email","dealer1@konza.go.ke")->first();
            $item = DealerRegistration::firstOrNew(['user_id' => $user->id]);
            if(!$item->exists) {
                $item->id = Str::uuid();
                $nextNumber = DealerRegistration::withTrashed()->count()+1;
                $mApplicationNumber = 'DLR/'.date('Y').'/'.$nextNumber;
                $item->application_number = $mApplicationNumber;
                $item->created_at = now();
            }
            $mExpiryDate = (now()->gt(Carbon::create(now()->year, 6, 30)) ? now()->addYear() : now())->setMonth(6)->endOfMonth();//30thJuneOfCurrentOrNextIfPast1JulyCurrentYear
            // Update
            $item->status_id = 4; // Approved
            $item->effective_date = $mExpiryDate->copy()->addDay()->startOfDay()->format('Y-m-d');
            $item->expiry_date = $mExpiryDate->format('Y-m-d');
            $item->save();

        // DynamicDealershipCategories-All
        $items = collect(range(1, 23))->map(fn($categoryId) => [
            'id' => Str::uuid(),
            'user_id' => $user->id,
            'dealer_registration_id' => $item->id,
            'category_id' => $categoryId,
            'status_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();
        UserDealershipService::insert($items);
    }
}