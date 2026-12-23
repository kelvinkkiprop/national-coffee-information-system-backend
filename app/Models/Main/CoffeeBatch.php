<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\MovementPermit;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;
use App\Models\Settings\MillingType;
use App\Models\Settings\MillingGrade;
use App\Models\Others\CoffeeBatchStatus;

class CoffeeBatch extends Model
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
        'grower_id',
        'factory_id',

        'stage_id',
        'phase_id',
        'batch_number',
        // 'operation_id',
        'traceability_id',
        'parent_batch_id',
        'coffee_species_id',
        'coffee_form_id',
        'input_weight',
        'output_weight',

        // Aggregation
        'harvest_season_id',
        // Processing
        'processing_method_id',
        'processing_type_id',
        'parchment_1',
        'parchment_2',
        'parchment_3',
        'parchment_light',
        'naturals',
        'mbuni',
        'estate_cured',
        'total_processed_coffee',
        'moisture_content',
        'fermentation_start_date',
        'fermentation_end_date',
        'drying_start_at',
        'drying_end_at',
        // Milling
        'miller_id',
        'mill_movement_permit_id',
        'milling_type_id',
        'outturn_number',
        'bulk_outturn_number',
        'bulk_milling_consent',
        'milled_at',
        'AA_total_weight',
        'AB_total_weight',
        'PB_total_weight',
        'MH_total_weight',
        'ML_total_weight',
        'NH_total_weight',
        'NL_total_weight',
        'RH_total_weight',
        'total_weight_milled',
        'AA_bags',
        'AB_bags',
        'PB_bags',
        'MH_bags',
        'ML_bags',
        'NH_bags',
        'NL_bags',
        'RH_bags',
        'total_bags_milled',
        'AA_pockets',
        'AB_pockets',
        'PB_pockets',
        'MH_pockets',
        'ML_pockets',
        'NH_pockets',
        'NL_pockets',
        'RH_pockets',
        'total_pockets_milled',
        'AA_total',
        'AB_total',
        'PB_total',
        'MH_total',
        'ML_total',
        'NH_total',
        'NL_total',
        'RH_total',
        'grade_total_milled',
        'AA_percentage_of_total',
        'AB_percentage_of_total',
        'PB_percentage_of_total',
        'MH_percentage_of_total',
        'ML_percentage_of_total',
        'NH_percentage_of_total',
        'NL_percentage_of_total',
        'RH_percentage_of_total',
        'total_percentage_of_total_milled',
        'AA_class_id',
        'AB_class_id',
        'PB_class_id',
        'MH_class_id',
        'ML_class_id',
        'NH_class_id',
        'NL_class_id',
        'RH_class_id',
        'bulked_milled',
        // Warehousing
        'warehouse_id',
        'warehouse_movement_permit_id',
        'warehouse_charges',
        'warehoused_at',
        // Dispatching
        'trading_method_id',
        'market_destination_id',
        'buyer_id',
        'trading_movement_permit_id',
        'dispatched_at',

        'remarks',
        'status_id',

        'created_at',
        'updated_at',
    ];


        /**
    * appends
    */
    protected $appends = [
        'bulk_milling_consent_url',
    ];


    /**
    * getters_and_setters
    */
    public function getBulkMillingConsentUrlAttribute()
    {
        $value = $this->bulk_milling_consent;
        if(is_null($value)){
            return null;
        }else{
            $path = config('app.asset_url').config('app.paths.file_download');
            return $path.$value;
        }
    }


    /**
     * grower
     */
    public function grower(){
        return $this->hasOne(User::class, 'id', 'grower_id');
    }

    /**
     * factory
     */
    public function factory(){
        return $this->hasOne(User::class, 'id', 'factory_id');
    }

    /**
     * deliveries
     */
    public function deliveries(){
        return $this->hasMany(CoffeeDelivery::class, 'batch_id', 'id');
    }

    /**
     * parentBatches
     */
    public function parentBatches(){
        return $this->hasMany(CoffeeBatch::class, 'parent_batch_id', 'id');
    }

    /**
     * coffeeSpecies
     */
    public function coffeeSpecies(){
        return $this->hasOne(CoffeeSpecies::class, 'id', 'coffee_species_id');
    }

    /**
     * coffeeForm
     */
    public function coffeeForm(){
        return $this->hasOne(CoffeeForm::class, 'id', 'coffee_form_id');
    }

    /**
     * movementPermit
     */
    public function movementPermit(){
        return $this->hasOne(MovementPermit::class, 'id', 'movement_permit_id');
    }

    /**
     * millingType
     */
    public function millingType(){
        return $this->hasOne(MillingType::class, 'id', 'milling_type_id');
    }

    /**
     * millingGrade
     */
    public function millingGrade(){
        return $this->hasOne(MillingGrade::class, 'id', 'milling_grade_id');
    }

    /**
     * status
     */
    public function status(){
        return $this->hasOne(CoffeeBatchStatus::class, 'id', 'status_id');
    }


}
