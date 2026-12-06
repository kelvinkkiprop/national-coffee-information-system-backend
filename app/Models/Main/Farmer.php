<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
// Add
use App\Models\Main\UserDealershipService;
use App\Models\Settings\Role;
use App\Models\Settings\Profile;
use App\Models\Settings\CommitteeMember;
use App\Models\Others\UserStatus;
use App\Models\Others\DealerRegistrationStatus;
use App\Models\Others\GrowerType;
use App\Models\Others\Country;
use App\Models\Others\Region;
use App\Models\Others\County;
use App\Models\Others\SubCounty;
use App\Models\Others\Ward;

class Farmer extends Model
{

    use HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = Str::uuid();
            }
        });
    }


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'name',
        'id_number',
        'phone_number',
        'gender_id',
        'country_id',
        'region_id',
        'county_id',
        'sub_county_id',
        'ward_id',

        // Temporary
        'factory_id',
        'grower_id',
        'grower_type_id',
        'county_name',
        'sub_county_name',
        'ward_name',
        'society_name',
        'factory_id',
        'factory_name',
        'grower_code',
        'estate_name',
        'estate_code',

        'status_id',
    ];


    /**
     * country
     */
    public function country(){
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    /**
     * region
     */
    public function region(){
        return $this->hasOne(Region::class, 'id', 'region_id');
    }

    /**
     * county
     */
    public function county(){
        return $this->hasOne(County::class, 'id', 'county_id');
    }

    /**
     * subCounty
     */
    public function subCounty(){
        return $this->hasOne(SubCounty::class, 'id', 'sub_county_id');
    }

    /**
     * ward
     */
    public function ward(){
        return $this->hasOne(Ward::class, 'id', 'ward_id');
    }

}
