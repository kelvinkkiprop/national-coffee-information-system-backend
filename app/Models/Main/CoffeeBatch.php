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
        'user_id',
        'stage_id',
        'phase_id',
        'batch_number',

        'operation_id',
        'parent_batch_id',
        'coffee_form_id',
        'input_weight',
        'output_weight',

        // Processing
        'factory_id',
        'processing_method_id',
        'processing_type_id',
        'parchment_1',
        'parchment_2',
        'parchment_3',
        'parchment_light',
        'naturals',
        'mbuni',
        'clean_coffee',
        'total_processed_coffee',
        'moisture_content',
        'processed_at',

        // Milling
        'miller_id',
        'milling_type_id',
        'outturn_number',
        'bulk_outturn_number',
        'milled_at',
        // Grades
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
        'AA_class',
        'AB_class',
        'PB_class',
        'MH_class',
        'ML_class',
        'NH_class',
        'NL_class',
        'RH_class',

        // Warehouse
        'warehouse_id',
        'booking_slip_number',
        'movement_permit_id',
        'warehoused_at',

        // Dispatch
        'trading_method_id',
        'dispatched_at',

        'remarks',
        'status_id',

        'created_at',
        'updated_at',
    ];


    /**
     * user
     */
    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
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
     * coffeeForm
     */
    public function coffeeForm(){
        return $this->hasOne(CoffeeForm::class, 'id', 'coffee_form_id');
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
