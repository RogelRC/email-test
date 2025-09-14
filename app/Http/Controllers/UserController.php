<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Http\Traits\ApiResponseTrait;
class UserController extends Controller
{
    use ApiResponseTrait;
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
            "birth_date" => "required|date|before:" . Carbon::now()->subYears(18)->format('Y-m-d'),
            "role" => "sometimes|string|in:user,admin"
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator, $request->except('password'));
        }

        // Set default role if not provided
        $data = $request->all();
        if (!isset($data['role'])) {
            $data['role'] = 'user';
        }

        try {
            $user = User::create($data);
            return $this->success($user, 'User created successfully', 201);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 'Failed to create user', 500);
        }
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
            return $this->validationError($validator, $request->except('password'));
        }

        try {
            $user->update($validator->validated());
            return $this->success($user, 'User updated successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 'Failed to update user', 500);
        }
    }


    public function destroy($id)
    {
        $user = User::findOrFail($id);

        try {
            $user->delete();
            return $this->success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 'Failed to delete user', 500);
        }
    }
}
