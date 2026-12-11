<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Main\Farmer;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Others\PlotRiskLevel;

class CoffeePlot extends Model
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
    */
    protected $fillable = [
        'id',
        'farmer_id',
        'size',
        'soil_profile',
        'tree_count',
        'coffee_species_id',
        'cooperative_society_id',
        'country_id',
        'county_id',
        'data_source_id',
        'latitude',
        'longitude',
        'geo_json_geometry',
        'greater_than_4ha',
        'risk_level_id',
        'object_id',
        // 'farm_id',
        'source_fid',
        'deforestation_free',
        'legal_compliance_status_id',

        // Others
        'kobo_uuid',
        'plot_uuid',
        'uuid_original',
        'status_id',

        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'greater_than_4ha' => 'boolean',
    ];


    /**
    * appends
    */
    protected $appends = [
        'risk_level_percentage',
    ];



    /**
    * getters_and_setters
    */
    public function getRiskLevelPercentageAttribute()
    {
        $value = $this->risk_level_id;
        if(is_null($value)){
            return null;
        }else{
            $percentage = $value*20;
            return $percentage;
        }
    }



    /**
     * farmer
     */
    public function farmer(){
        return $this->hasOne(Farmer::class, 'id', 'farmer_id');
    }

    /**
     * coffeeSpecies
     */
    public function coffeeSpecies(){
        return $this->hasOne(CoffeeSpecies::class, 'id', 'coffee_species_id');
    }

    /**
     * riskLevel
     */
    public function riskLevel(){
        return $this->hasOne(PlotRiskLevel::class, 'id', 'risk_level_id');
    }

}
