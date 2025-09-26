<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Api\ApiResponseTrait;

class UserController extends Controller
{

    use ApiResponseTrait;
    public function index()
    {
        $users = UserResource::collection(User::get());
        return $this->apiResponse($users , 'Users retrieved successfully' , 200);
    }

    public function show($id)
    {
        
        $user = User::find($id);
        if ($user) {
            return $this->apiResponse(new UserResource($user) , 'User retrieved successfully' , 200);
        } else {
            return $this->apiResponse(null , 'User not found' , 404);
        }

    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users|min:15|max:255',
            'password' => 'required|min:6|max:255',
            'confirm_password' => 'required|min:6|max:255|same:password',
            'type' => 'required|in:admin,user',
        ]);

        if ($validator->fails()) {
            return $this->apiResponse(null , $validator->errors() , 400);
        }
        
        $user = User::create(request()->all());
        if ($user) {
            return $this->apiResponse(new UserResource($user) , 'User created successfully' , 201);
        } else {
            return $this->apiResponse(null , 'User not found' , 404);
        }
    }
    
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|min:15|max:255',
            'password' => 'required|min:6|max:255',
            'confirm_password' => 'required|min:6|max:255|same:password',
            'type' => 'required|in:admin,user',
        ]);

        if ($validator->fails()) {
            return $this->apiResponse(null , $validator->errors() , 400);
        }

        $user = User::find($id);
        if ($user) {
            
            $user->update(request()->all());
            return $this->apiResponse(new UserResource($user) , 'User updated successfully' , 200);
        }
        return $this->apiResponse(null , 'User not found' , 404);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return $this->apiResponse(null , 'User deleted successfully' , 200);
        }
        return $this->apiResponse(null , 'User not found' , 404);
    }

}
