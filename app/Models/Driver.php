<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'gender',
        'birth_date',
        'national_id',
        'passport',
        'address',
        'phone',
        'email',
        'license',
        'nationality',
        'family_phone',
        'family_address',
        'image',
        'lencese_image',
    ];

    protected $table = 'drivers';
    
    public function car(){
        return $this->hasOne(Car::class);
    }

    public function trip(){
        return $this->hasOne(Trip::class);
    }

    public function risk()
    {
        return $this->hasMany(Risk::class , 'driver_id');
    }


}
