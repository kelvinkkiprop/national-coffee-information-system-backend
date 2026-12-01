<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Main\CoffeePlot;
use App\Models\Settings\CoffeeForm;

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

        'user_id',
        'farmer_id',
        'plot_id',
        'coffee_form_id',
        'delivery_date',
        'quantity',

        'lot_id',
        'recorded_by',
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
     * farmer
     */
    public function farmer(){
        return $this->hasOne(User::class, 'id', 'farmer_id');
    }

    /**
     * coffeeForm
     */
    public function coffeeForm(){
        return $this->hasOne(CoffeeForm::class, 'id', 'coffee_form_id');
    }

    /**
     * lot
     */
    public function lot(){
        return $this->hasOne(CoffeeLot::class, 'id', 'lot_id');
    }

    /**
     * plot
     */
    public function plot(){
        return $this->belongsTo(CoffeePlot::class, 'plot_id', 'id');
    }



}
