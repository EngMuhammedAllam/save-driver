<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiskController extends Controller
{
    public function showAllRisks(){
        $risks = Risk::get()->all();
        return $risks ;
    }
}
