<?php

namespace App\Models\Main;

use Illuminate\Database\Eloquent\Model;
// Add
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
// Add
use App\Models\User;
use App\Models\Main\Payment;
use App\Models\Settings\MovementPermitType;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;
use App\Models\Settings\IssuingBody;
use App\Models\Others\MovementPermitStatus;
use App\Models\Others\PaymentStatus;
use App\Models\Others\County;

class MovementPermit extends Model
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
        'application_number',
        'issuing_body_id',
        'type_id',
        'county_id',
        'mark',
        'coffee_species_id',
        'coffee_form_id',
        'number_of_bags',
        'vehicle_registration_number',
        'origin',
        'destination',
        'distance',
        'driver_name',
        'driver_id_number',
        'booking_slip',
        'booking_slip_number',

        // 'professional_skills_of_persons_engaged',
        // 'brief_company_profile ',
        // 'directors_details ',
        // 'supporting_documents ',

        'date_of_issue',
        'effective_date',
        'duration',
        'expiry_date',
        'payment_id',
        'payment_status_id',
        'used',
        'status_id',

        'created_at',
        'updated_at',
    ];


    /**
    * appends
    */
    protected $appends = [
        'booking_slip_url',
    ];


    /**
    * getters_and_setters
    */
    public function getBookingSlipUrlAttribute()
    {
        $value = $this->booking_slip;
        if(is_null($value)){
            return null;
        }else{
            $path = config('app.asset_url').config('app.paths.file_download');
            return $path.$value;
        }
    }



    /**
     * user
     */
    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    /**
     * type
     */
    public function type(){
        return $this->hasOne(MovementPermitType::class, 'id', 'type_id');
    }

    /**
     * paymentStatus
     */
    public function paymentStatus(){
        return $this->hasOne(PaymentStatus::class, 'id', 'payment_status_id');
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
     * issuingBody
     */
    public function issuingBody(){
        return $this->hasOne(IssuingBody::class, 'id', 'issuing_body_id');
    }

    /**
     * payment
     */
    public function payment(){
        return $this->hasOne(Payment::class, 'id', 'payment_id');
    }

    /**
     * county
     */
    public function county(){
        return $this->hasOne(County::class, 'id', 'county_id');
    }

    /**
     * status
     */
    public function status(){
        return $this->hasOne(MovementPermitStatus::class, 'id', 'status_id');
    }

}

