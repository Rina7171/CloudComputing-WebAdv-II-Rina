<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;

class AuthController extends Controller
{
    // for register
    public function register(Request $request){
    $request->validate([
        'firstname' => ['required', 'string', 'max:255'],
        'lastname'  => ['required', 'string', 'max:255'],
        'email'     => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password'  => ['required', 'confirmed', Rules\Password::defaults()],
        'role'      => ['required', 'in:borrower,lender'],
    ]);

    $user = User::create([
        'firstname' => $request->firstname,
        'lastname'  => $request->lastname,
        'role'      => $request->role,
        'email'     => $request->email,
        'password'  => Hash::make($request->password),
    ]);

    // Create token (auto-login after register)
    $token = $user->createToken($user->role . '-token')->plainTextToken;

    return response()->json([
        'message' => 'Registration successful',
        'user' => [
            'id'        => $user->id,
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'email'     => $user->email,
            'role'      => $user->role,
        ],
        'token' => $token,
    ], 201);
}
    //for login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = Auth::user();

        $token = $user->createToken($user->role . '-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'        => $user->id,
                'firstname' => $user->firstname,
                'lastname'  => $user->lastname,
                'email'     => $user->email,
                'role'      => $user->role,
            ],
        ]);
    }

    /**
     * Logout and revoke token
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        // Revoke the current access token
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Return the authenticated user info
     */
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id'        => $user->id,
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'email'     => $user->email,
            'role'      => $user->role,
        ]);
    }
}
