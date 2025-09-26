<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'type',
        'color',
        'plate_number',
        'model',
        'status',
        'image',
        'lencese_image',
    ];
    protected $table = 'cars';


    public function driver(){
        return $this->hasOne(Driver::class , 'car_id');
    }

    public function trip(){
        return $this->hasOne(Trip::class , 'car_id');
    }

    public function risk()
    {
        return $this->hasMany(Risk::class , 'car_id');
    }
}
