<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskImage extends Model
{
    use HasFactory;
    protected $table = 'risk_images';
    protected $fillable = [
        'image',
        'risk_id',
    ];
    public function risk()
    {
        return $this->belongsTo(Risk::class, 'risk_id');
    }
}
