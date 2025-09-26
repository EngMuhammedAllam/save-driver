<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Trip;
use App\Models\Driver;
use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trips = Trip::paginate(1000);

        return view('admin.trips.index' , compact('trips'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $drivers = Driver::all();
        $cars = Car::all();
        return view('admin.trips.create' , compact('drivers' , 'cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTripRequest $request)
    {
        
        try {
            // Your code here
            Trip::create([
                'number'   => $request->number,
                'destance' => $request->destance,
                'date'     => $request->date,
                'time'     => $request->time,
                'car_id'   => $request->car_id,
                'driver_id' => $request->driver_id,
                'start_address' => $request->start_address,
                'end_address' => $request->end_address,
    
            ]);
            return redirect()->route('admin.trips.index')->with('success' , 'Trip created successfully');
            
        } catch (\Exception $e) {
            // Log the error if needed
            return redirect()->route('admin.trips.index')->with('error' , 'An error occurred. Please try again later.');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $trip = Trip::findOrFail($id);
        $drivers = Driver::all();
        $cars = Car::all();
        return view('admin.trips.edite' , compact('trip' , 'drivers' , 'cars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTripRequest $request, $id)
    {

        try {
            // Your code here
            $trip = Trip::findOrFail($id);
            $trip->update([
                'number'   => $request->number,
                'destance' => $request->destance,
                'date'     => $request->date,
                'time'     => $request->time,
                'car_id'   => $request->car_id,
                'driver_id' => $request->driver_id,
                'start_address' => $request->start_address,
                'end_address' => $request->end_address,
    
            ]);
            return redirect()->route('admin.trips.index')->with('success' , 'Trip updated successfully');
            // If an error occurs, throw an exception
            throw new \Exception("An error occurred.");
            
            // Continue with the rest of your code
            
        } catch (\Exception $e) {
            // Log the error if needed
            return redirect()->back()->with('error' , 'An error occurred. Please try again later.');
            // Show a generic error message
            abort(500, "An error occurred. Please try again later.");
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (Trip::destroy($id)) {
            return redirect()->route('admin.trips.index')->with('error' , 'An error occurred. Please try again later.');
            
        } else {
            $trip = Trip::findOrFail($id);
            $trip->delete();
            return redirect()->route('admin.trips.index')->with('success' , 'Trip deleted successfully');
        }

    }
}
