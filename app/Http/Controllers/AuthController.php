<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Register
    public function register(StoreUserRequest $request)
    {
            $fields = $request->validated();

            $role = Role::where('name', $fields['role'])->firstOrFail();

            $user = User::create([
                'role_id' => $role->id,
                'name' => $fields['name'],
                'email' => $fields['email'],
                'password' => bcrypt($fields['password']),
            ]);

            $token = $user->createToken('slms_token')->plainTextToken;

            return response()->json([
                'user' => $user,
                'token' => $token
            ], 201);
    }

    // Login
    public function login(LoginUserRequest $request)
    {
        $fields = $request->validated();

        // Eager load role
        $user = User::with('role')->where('email', $fields['email'])->first();

        if (!$user || !Hash::check($fields['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.']
            ]);
        }

        $token = $user->createToken('slms_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }


    // Logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
