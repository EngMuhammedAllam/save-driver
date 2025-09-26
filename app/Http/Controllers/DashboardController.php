<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Risk;
use App\Models\Trip;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        $cars = Car::all();
        $drivers = Driver::all();
        $trips    = Trip::all();
        $tripsPag    = Trip::latest()->take(5)->get();
        $risks = Risk::all();
        $risksPag = Risk::latest()->take(5)->get();



        $chart_risk = Risk::select(DB::raw('count(*) as count'), DB::raw('DATE_FORMAT(created_at, \'%Y-%m-%d\') as date'))
                         ->whereYear('created_at', date('Y'))
                         ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')")
                         )->pluck('count', 'date');
                         $risk_values = $chart_risk->values()->toArray();
                        $riskKeys =  $chart_risk->keys()->toArray();
        $chart_cars = Car::select(DB::raw('count(*) as count'), DB::raw('DATE_FORMAT(created_at, \'%Y-%m-%d\') as date'))
                         ->whereYear('created_at', date('Y'))
                         ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')")
                         )->pluck('count', 'date');
                         $cars_values = $chart_cars->values()->toArray();
                         $carsKeys =  $chart_cars->keys()->toArray();
                        //  dd($cars_values , $carsKeys); ;


        $carts_drivers = Driver::select(DB::raw('count(*) as count'), DB::raw('DATE_FORMAT(created_at, \'%Y-%m-%d\') as date'))
                         ->whereYear('created_at', date('Y'))
                         ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')")
                         )->pluck('count', 'date');
                         $drivers_values = $carts_drivers->values()->toArray();
                         $driversKeys =  $carts_drivers->keys()->toArray();

        $charts_trips = Trip::select(DB::raw('count(*) as count'), DB::raw('DATE_FORMAT(created_at, \'%Y-%m-%d\') as date'))
                         ->whereYear('created_at', date('Y'))
                         ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')")
                         )->pluck('count', 'date');
                         $trips_values = $charts_trips->values()->toArray();
                         $tripsKeys =  $charts_trips->keys()->toArray();




        return view('admin.dashboard' , compact('users', 'cars', 'drivers', 'risksPag' , 'tripsPag' , 'trips', 'risks' , 'risk_values','riskKeys' ,'cars_values','carsKeys','drivers_values','driversKeys' ,'trips_values','tripsKeys'));
    }

}
