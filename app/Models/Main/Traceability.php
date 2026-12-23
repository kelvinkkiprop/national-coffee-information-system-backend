<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;
use App\Models\Settings\MillingType;
use App\Models\Settings\MillingGrade;
use App\Models\Others\TraceabilityStatus;;
use App\Models\Others\TraceabilityStage;

class Traceability extends Model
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
        'traceability_mark',
        'coffee_species_id',
        'coffee_form_id',
        'stage_id',
        'weight',

        // Others
        'outturn_number',
        'bulk_outturn_number',
        'remarks',
        'status_id',

        'created_at',
        'updated_at',
    ];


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
     * stage
     */
    public function stage(){
        return $this->belongsTo(TraceabilityStage::class, 'stage_id', 'id');
    }

    /**
     * status
     */
    public function status(){
        return $this->belongsTo(TraceabilityStatus::class, 'status_id', 'id');
    }

    /**
     * batch
     */
    public function batch(){
        // return $this->hasOne(CoffeeBatch::class, 'operation_id', 'id');
        return $this->hasOne(CoffeeBatch::class, 'traceability_id', 'id');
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
