<?php

namespace App\Http\Controllers;

// use App\Traits\ImagesTrait;
use App\Models\Car;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //  use ImagesTrait;

    public function index()
    {
        $cars = Car::paginate(500);
        return view('admin.cars.index' , compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        try {
            // Your code here
            $file_extention = $request->file('image')->getClientOriginalExtension();
            $file_name1 = time() . '1' . '.' . $file_extention;
            $path = 'images/cars' ;
            $request->file('image')->move($path , $file_name1);
    
            $file_extention = $request->file('lencese_image')->getClientOriginalExtension();
            $file_name2 = time() . '2' . '.' . $file_extention;
            $path = 'images/cars' ;
            $request->file('lencese_image')->move($path , $file_name2);
            // return $file_name ;
            Car::create([
                'name' => $request->name,
                'type' => $request->type,
                'color' => $request->color,
                'plate_number' => $request->plate_number,
                'model' => $request->model,
                'status' => $request->status,
                'image' => $file_name1,
                'lencese_image' => $file_name2,
            ]);
            return redirect()->route('admin.cars.index')->with('success' , 'Car created successfully');
            
        } catch (\Exception $e) {
            return redirect()->route('admin.cars.index')->with('error' , 'An error occurred. Please try again later.');
        }
        


    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $car = Car::findOrFail($id);
        return view('admin.cars.edite' , compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, $id)
    {
        try {
            // Your code here
            $car = Car::findOrFail($id);
            if($request->hasFile('image')){
                $file_extention1 = $request->file('image')->getClientOriginalExtension();
                $file1 = time() . '1' . '.' . $file_extention1;
                $path = 'images/cars' ;
                $request->file('image')->move($path , $file1);
            }else
            {
                $file1 = $car->image;
            }
    
            if($request->hasFile('lencese_image')){
                $file_extention2 = $request->file('lencese_image')->getClientOriginalExtension();
                $file2 = time() . '2' . '.' . $file_extention2;
                $path = 'images/cars' ;
                $request->file('lencese_image')->move($path , $file2);
            }else
            {
                $file2 = $car->lencese_image;
            }
            
            $car->update([
                'name' => $request->name,
                'type' => $request->type,
                'color' => $request->color,
                'plate_number' => $request->plate_number,
                'model' => $request->model,
                'status' => $request->status,
                'image' => $file1,
                'lencese_image' => $file2,
            ]);
            return redirect()->route('admin.cars.index')->with('success' , 'Car updated successfully');
            
        } catch (\Exception $e) {
            return redirect()->route('admin.cars.index')->with('error' , 'An error occurred. Please try again later.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $car = Car::find($id);
        if(!$car){
            return redirect()->route('admin.cars.index')->with('error' , 'An error occurred. Please try again later.');
        }else{
            $car->delete();
            return redirect()->route('admin.cars.index')->with('success' , 'Car deleted successfully');
        }
    }
}
