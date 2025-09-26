<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Risk;
use App\Models\Trip;
use App\Models\Driver;
use App\Models\RiskImage;
use App\Http\Requests\StoreRiskRequest;
use App\Http\Requests\UpdateRiskRequest;

class RiskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $risks = Risk::paginate(600);
        // return $risks 
        // foreach($risks->images as $image){
        //     return $image->id ;
        // }
        return view('admin.risks.index' , compact('risks'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cars = Car::all();
        $drivers = Driver::all();
        $trips = Trip::all();
        return view('admin.risks.create' , compact('cars' , 'drivers' , 'trips'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRiskRequest $request)
    {

        try {
          


          $r=  Risk::create([
                'risk' => $request->risk,
                'car_id' => $request->car_id,
                'driver_id' => $request->driver_id,
                'trip_id' => $request->trip_id,
            ]);
            // Your code here
            foreach($request->images as $image){
                $file_extention = $image->getClientOriginalName();
                $file = time() . '.' . $file_extention;
                $path = 'images/cars' ;
                $image->move($path , $file);

                RiskImage::create([
                    'image' => $file,
                    'risk_id' => $r->id,
                ]);
            }
                    
            return redirect()->route('admin.risks.index')->with('success' , 'Risk created successfully');
            // If an error occurs, throw an exception
            throw new \Exception("An error occurred.");
            
            // Continue with the rest of your code
            
        } catch (\Exception $e) {
            // Log the error if needed
            return redirect()->route('admin.risks.index')->with('error' , 'An error occurred. Please try again later.');
            // Show a generic error message
            abort(500, "An error occurred. Please try again later.");
        }       

    }

    /**
     * Display the specified resource.
     */
    public function show(Risk $risk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $risk = Risk::findOrFail($id);
        $cars = Car::all();
        $drivers = Driver::all();
        $trips = Trip::all();
        return view('admin.risks.edite' , compact('risk' , 'cars' , 'drivers' , 'trips'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRiskRequest $request, $id)
    {
        try {
            // Your code here
            $risk = Risk::findOrFail($id);
            $risk->update([
                'risk' => $request->risk,
                'car_id' => $request->car_id,
                'driver_id' => $request->driver_id,
                'trip_id' => $request->trip_id,
            ]);
            return redirect()->route('admin.risks.index')->with('success' , 'Risk updated successfully');
            // If an error occurs, throw an exception
            throw new \Exception("An error occurred.");
            
            // Continue with the rest of your code
            
        } catch (\Exception $e) {
            return redirect()->route('admin.risks.index')->with('error' , 'An error occurred. Please try again later.');
        }

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $risk = Risk::findOrFail($id);
        if(!$risk){
            return redirect()->route('admin.risks.index')->with('error' , 'An error occurred. Please try again later.');
        }else
        {
            $risk->delete();
            return redirect()->route('admin.risks.index')->with('success' , 'Risk deleted successfully');
        }
    }
}
