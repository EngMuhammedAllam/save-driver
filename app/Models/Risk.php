<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    use HasFactory;

    protected $table = 'risks';

    protected $fillable = [
        'risk',
        'car_id',
        'driver_id',
        'trip_id',
    ];


    public function car()
    {
        return $this->belongsTo(Car::class , 'car_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class , 'driver_id');
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class , 'trip_id');
    }

    public function images()
    {
        return $this->hasMany(RiskImage::class , 'risk_id');
    }


}
