<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function register(request $request)
    {
       $request->validate([
           'name' => 'required|string|max:255',
           'email' => 'required|string|email|max:255|unique:users',
           'password' => 'required|string|min:8|confirmed',
       ]);

         $user = User::create([
              'name' => $request->name,
              'email' => $request->email,
              'password' => Hash::make($request->password),
         ]);

            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);
    }
    public function login(request $request)
    {
       if (!Auth::attempt($request->only('email', 'password'))) {
           return response()->json([
               'message' => 'Invalid login details'
           ], 401);
       }

       $user = User::where('email', $request->email)->firstOrFail();

       $token = $user->createToken('auth_token')->plainTextToken;

       return response()->json([
           'message' => 'User logged in successfully',
           'user' => $user,
           'access_token' => $token,
           'token_type' => 'Bearer',
       ]);
    }
    public function logout(request $request)
    {
       $request->user()->tokens()->delete();

       return response()->json([
           'message' => 'User logged out successfully'
       ]);
    }
}
