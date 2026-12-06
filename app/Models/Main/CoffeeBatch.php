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
        'outturn_number',
        'milled_at',
        // Warehouse
        'warehouse_id',
        'booking_slip_number',
        'movement_permit_id',
        'warehoused_at',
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

}
