<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
// import
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
// Add
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Main\DealerRegistration;
use App\Models\Main\UserDealershipService;

class ImportRegisteredDealer implements ToModel, WithStartRow
{

    // variables 
    private $dealershipCategoryId;

    public function __construct($dealershipCategoryId)
    {
        $this->dealershipCategoryId = $dealershipCategoryId;
    }
        
    /**
    * startRow
    */
    public function startRow(): int
    {
        return 2; // Skip_first_row
    }
      
    /**
    * model
    */
    public function model(array $row): Model|null
    {
        // return new User([
        //     'id' => Str::uuid(),
        //     'name' => $row[0],
        //     'email' => $row[3],
        //     'role_id' => 10, //Dealer
        //     'password' => Hash::make($row[3]),//Phone
        //     "created_at"=>now()
        // ]);

        return DB::transaction(function () use ($row) {
            // User 
            // $user = User::updateOrCreate(['email' => $row[4]],[
            //     'id' => Str::uuid(),
            //     'name' => $row[0],
            //     'phone' => $row[3],
            //     'email' => $row[4],
            //     'role_id' => 10, // Dealer
            //     'password' => Hash::make($row[3]), // Phone
            //     'created_at' => now(),
            // ]);
            $user = User::firstOrNew(['email' => $row[4]]);
            if(!$user->exists) {
                $user->id = Str::uuid();
                $user->password = Hash::make($row[3]);
            }
            // Update
            $user->name = $row[0];
            $user->phone = $row[3];
            $user->role_id = 10;
            $user->save();

            // DealerRegistration
            // $item = DealerRegistration::firstOrCreate(['user_id' => $user->id],[
            //     'id' => Str::uuid(),
            //     'user_id' => $user->id,
            //     'application_number' => $mApplicationNumber,
            //     'status_id' => 4, // Approved
            //     'expiry_date' => Carbon::parse($row[1])->format('Y-m-d'),
            //     'created_at' => now(),
            // ]);
            $item = DealerRegistration::firstOrNew(['user_id' => $user->id]);
            if(!$item->exists) {
                $item->id = Str::uuid();
                $nextNumber = DealerRegistration::withTrashed()->count()+1;
                $mApplicationNumber = 'DLR/'.date('Y').'/'.$nextNumber;
                $item->application_number = $mApplicationNumber;
                $item->created_at = now();
            }
            // Update
            $item->status_id = 4; // Approved 
            // Log::alert($row[1]);
            $mDate = Carbon::instance(Date::excelToDateTimeObject($row[1])); //Convert Excel date serial number    
            $item->effective_date = $mDate->copy()->subYear()->addDay(1)->format('Y-m-d');
            $item->expiry_date = $mDate->format('Y-m-d');
            // $item->effective_date = Carbon::createFromFormat('d-m-Y', trim($row[1]))->subYear()->format('Y-m-d');
            // $item->expiry_date = Carbon::createFromFormat('d-m-Y', trim($row[1]))->format('Y-m-d');
            $item->save();

            // UserDealership 
            UserDealershipService::updateOrCreate([
                'user_id' => $user->id,
                'category_id' => $this->dealershipCategoryId, //CanBeMany
                ],[
                'user_id' => $user->id,
                'dealer_registration_id' => $item->id,
                'category_id' => $this->dealershipCategoryId,
                'status_id' => 2, // Active
            ]);
            return $user;
        });

    }
}