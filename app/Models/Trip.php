<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;
    protected $fillable = [
        'number',
        'destance',
        'date',
        'time',
        'car_id',
        'driver_id',
        'start_address',
        'end_address',
        
    ];
    protected $table = 'trips';

    public function car(){
        return $this->belongsTo(Car::class , 'car_id');
    }

    public function driver(){
        return $this->belongsTo(Driver::class , 'driver_id');
    }

    public function risk()
    {
        return $this->hasMany(Risk::class , 'trip_id');
    }

}
