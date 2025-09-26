<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::paginate(1000);
        return view('admin.drivers.index' , compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDriverRequest $request)
    {

        try {
            // Your code here
            if($request->hasFile('image')){
                $file_extention1 = $request->file('image')->getClientOriginalExtension();
                $file1 = time() . '1' . '.' . $file_extention1;
                $path = 'images/drivers' ;
                $request->file('image')->move($path , $file1);
            }
    
            if($request->hasFile('lencese_image')){
                $file_extention2 = $request->file('lencese_image')->getClientOriginalExtension();
                $file2 = time() . '2'  . '.' . $file_extention2;
                $path = 'images/drivers' ;
                $request->file('lencese_image')->move($path , $file2);
            }
    
            Driver::create([
                'name' => $request->name,
                // 'type' => $request->type,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'national_id' => $request->national_id,
                'passport' => $request->passport,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                // 'status' => $request->status,
                'license' => $request->license,
                'nationality' => $request->nationality,
                'family_phone' => $request->family_phone,
                'family_address' => $request->family_address,
                'image'   => $file1,
                'lencese_image' => $file2,
                
            ]);
            return redirect()->route('admin.drivers.index')->with('success' , 'Driver created successfully');
            
        } catch (\Exception $e) {
            // Log the error if needed
            return redirect()->route('admin.drivers.index')->with('error' , 'An error occurred. Please try again later.');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Driver $driver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('admin.drivers.edite', compact('driver'));
    } 

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDriverRequest $request, $id)
    {
        try {
            $driver = Driver::findOrFail($id);

            if($request->hasFile('image')){
                $file_extention1 = $request->file('image')->getClientOriginalExtension();
                $file1 = time() . '1' . '.' . $file_extention1;
                $path = 'images/drivers' ;
                $request->file('image')->move($path , $file1);
            }else{
                $file1 = $driver->image;
            }
    
            if($request->hasFile('lencese_image')){
                $file_extention2 = $request->file('lencese_image')->getClientOriginalExtension();
                $file2 = time() . '2'  . '.' . $file_extention2;
                $path = 'images/drivers' ;
                $request->file('lencese_image')->move($path , $file2);
            }else{
                $file2 = $driver->lencese_image;
            }
    
    
            $driver->update([
                'name' => $request->name,
                // 'type' => $request->type,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'national_id' => $request->national_id,
                'passport' => $request->passport,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                'status' => $request->status,
                'license' => $request->license,
                'nationality' => $request->nationality,
                'family_phone' => $request->family_phone,
                'family_address' => $request->family_address,
                'image'   => $file1,
                'lencese_image' => $file2,
            ]);
            return redirect()->route('admin.drivers.index')->with('success' , 'Driver updated successfully');
            
        } catch (\Exception $e) {
            // Log the error if needed
            return redirect()->route('admin.drivers.index')->with('error' , 'An error occurred. Please try again later.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $driver = Driver::findOrFail($id);
        if(!$driver){ 
            return redirect()->back()->with('error' , 'An error occurred. Please try again later.');
        } else
        {
            $driver->delete();
            return redirect()->route('admin.drivers.index')->with('success' , 'Driver deleted successfully');
        }

    }
}
