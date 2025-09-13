<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class UserController extends Controller
{
    public function index()
    {
        return User::all();
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name"=> "required|string|max:100",
            "email"=> "required|email|unique:users,email",
            "password"=> "required|string|min:8",
            "phone_number"=> "numeric|unique:users,phone_number|digits:10",
            "city_code"=> "required|numeric",
            "id_number"=> "required|numeric|unique:users,id_number|digits_between:1,11",
            "birth_date" => "required|date|before:" . Carbon::now()->subYears(18)->format('Y-m-d')
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        return User::create($request->all());
    }

    public function show($id)
    {
        return User::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            "name" => "sometimes|string|max:100",
            "email" => "sometimes|email|unique:users,email,{$id},id",
            "password" => "sometimes|string|min:8",
            "phone_number" => "sometimes|numeric|digits:10|unique:users,phone_number,{$id},id",
            "city_code" => "sometimes|numeric",
            "id_number" => "sometimes|numeric|digits_between:1,11|unique:users,id_number,{$id},id",
            "birth_date" => "sometimes|date|before:" . Carbon::now()->subYears(18)->format('Y-m-d')
        ]);
    
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
    
        $user->update($validator->validated());
    
        return response()->json($user, 200);
    }
    

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();
        return $user;
    }
}
