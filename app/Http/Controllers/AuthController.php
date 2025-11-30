<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // TAMPILAN REGISTER
    public function showRegister()
    {
        return view('user.create');
    }

    public function showLogin()
    {
        return view('login'); // pastikan file ada di resources/views/login.blade.php
    }


    // User Register
    public function userRegister(Request $request)
{
    $request->validate([
        'userName' => 'required|string|max:30|unique:users',
        'password' => 'required|string|min:6',
        'email' => 'required|email|max:100|unique:users',
    ]);

    $user = User::create([
        'userName' => $request->userName,
        'password' => Hash::make($request->password), // wajib hash
        'email' => $request->email, 
    ]);

    Auth::login($user);

    return response()->json([
        'success' => true,
        'message' => 'User berhasil dibuat dan login!',
        'redirect' => url('/login')
    ]);
}


    // User Login
   public function login(Request $request)
{
    try {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('userName', $request->username)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Username tidak ditemukan'], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Password salah'], 401);
        }

        $remember = $request->has('remember');
        Auth::login($user, $remember);

        return response()->json(['success' => true, 'redirect' => url('/user/news')]);
        
    } catch (\Throwable $e) {
        // debug: tampilkan error di browser
        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error: '.$e->getMessage()
        ], 500);
    }
}


    // Admin Login
    public function adminLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid admin credentials'
            ], 401);
        }

        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Admin login successful',
            'admin' => $admin,
            'token' => $token
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }

    // Get Current User
    public function userProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}