<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Main\CoffeePlot;
use App\Models\Main\Farmer;
use App\Models\Settings\CoffeeForm;
use App\Models\Settings\CoffeeSpecies;

class CoffeeDelivery extends Model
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
        'delivery_number',

        'grower_id',
        'factory_id',
        'farmer_id',
        'plot_id',
        'coffee_species_id',
        'coffee_form_id',
        'delivery_date',
        'weight',

        'batch_id',
        'recorded_by',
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
     * coffeeForm
     */
    public function coffeeForm(){
        return $this->hasOne(CoffeeForm::class, 'id', 'coffee_form_id');
    }

    /**
     * plot
     */
    public function plot(){
        return $this->belongsTo(CoffeePlot::class, 'plot_id', 'id');
    }

    /**
     * recordedBy
     */
    public function recordedBy(){
        return $this->hasOne(User::class, 'id', 'recorded_by');
    }

    /**
     * batch
     */
    public function batch(){
        return $this->hasOne(CoffeeBatch::class, 'id', 'batch_id');
    }


}
