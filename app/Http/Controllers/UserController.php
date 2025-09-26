<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(500);
        return view('admin.users.index' , compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        try {
            // Your code here
            if ($request->password != null && $request->password == $request->confirm_password) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'type' => $request->type,
                ]);
                return redirect()->route('admin.users.index')->with('success' , 'User Created Successfully');
            }else{
                return redirect()->back()->with('error' , 'Passwords do not match');
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error' , 'An error occurred. Please try again later.');

        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edite' , compact('user'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id)
    {

        try {
            // Your code here
            $user = User::findOrFail($id);
            if ($request->password != null) {
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'type' => $request->type,
                ]);
               return redirect()->route('admin.users.index')->with('success' , 'User Updated Successfully');
            }
            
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
        $user = User::findOrFail($id);
        if(!$user){
            return redirect()->route('admin.users.index')->with('error' , 'An error occurred. Please try again later.');
        }else{
            $user->delete();
            return redirect()->route('admin.users.index')->with('success' , 'Car deleted successfully');
        }

    }
}
