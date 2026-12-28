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
        'bulked_milled',
        // Arabica
        'AA_total_weight',
        'AB_total_weight',
        'PB_total_weight',
        'C_total_weight',
        'E_total_weight',
        'TT_total_weight',
        'T_total_weight',
        'MH_total_weight',
        'ML_total_weight',
        'total_arabica_weight_milled',
        'AA_percentage_of_total',
        'AB_percentage_of_total',
        'PB_percentage_of_total',
        'C_percentage_of_total',
        'E_percentage_of_total',
        'TT_percentage_of_total',
        'T_percentage_of_total',
        'MH_percentage_of_total',
        'ML_percentage_of_total',
        'total_arabica_percentage_of_total_milled',
        'AA_bags',
        'AB_bags',
        'PB_bags',
        'C_bags',
        'E_bags',
        'TT_bags',
        'T_bags',
        'MH_bags',
        'ML_bags',
        'total_arabica_bags_milled',
        'AA_pockets',
        'AB_pockets',
        'PB_pockets',
        'C_pockets',
        'E_pockets',
        'TT_pockets',
        'T_pockets',
        'MH_pockets',
        'ML_pockets',
        'total_arabica_pockets_milled',
        'AA_class_id',
        'AB_class_id',
        'PB_class_id',
        'C_class_id',
        'E_class_id',
        'TT_class_id',
        'T_class_id',
        'MH_class_id',
        'ML_class_id',
        // Robusta
        'RH_total_weight',
        'RL_total_weight',
        'UG1_total_weight',
        'UG2_total_weight',
        'UG3_total_weight',
        'Screen14_total_weight',
        'Screen16_total_weight',
        'Screen18_total_weight',
        'total_robusta_weight_milled',
        'RH_percentage_of_total',
        'RL_percentage_of_total',
        'UG1_percentage_of_total',
        'UG2_percentage_of_total',
        'UG3_percentage_of_total',
        'Screen14_percentage_of_total',
        'Screen16_percentage_of_total',
        'Screen18_percentage_of_total',
        'total_robusta_percentage_of_total_milled',
        'RH_bags',
        'RL_bags',
        'UG1_bags',
        'UG2_bags',
        'UG3_bags',
        'Screen14_bags',
        'Screen16_bags',
        'Screen18_bags',
        'total_robusta_bags_milled',
        'RH_pockets',
        'RL_pockets',
        'UG1_pockets',
        'UG2_pockets',
        'UG3_pockets',
        'Screen14_pockets',
        'Screen16_pockets',
        'Screen18_pockets',
        'total_robusta_pockets_milled',
        'RH_class_id',
        'RL_class_id',
        'UG1_class_id',
        'UG2_class_id',
        'UG3_class_id',
        'Screen14_class_id',
        'Screen16_class_id',
        'Screen18_class_id',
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
