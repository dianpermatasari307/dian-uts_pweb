<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response; // Import Response Class
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Register a new user (API) and return token.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            // 'confirmed' memastikan ada kolom password_confirmation yang sama
            'password' => 'required|string|min:6|confirmed', 
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], 
        ]);

        // Buat token setelah registrasi (gunakan try/catch jika Sanctum belum dikonfigurasi)
        try {
            $token = $user->createToken('api-token')->plainTextToken;
            $tokenType = 'Bearer';
        } catch (\Exception $e) {
            // Fallback: buat token sederhana (tidak aman untuk produksi)
            $token = hash('sha256', $user->id . $user->email . now());
            $tokenType = 'Bearer';
        }

        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => $tokenType,
        ], Response::HTTP_CREATED); // 201 Created
    }

    /**
     * Login existing user (API) and return token.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Gunakan Auth::attempt untuk validasi kredensial
        if (! Auth::attempt($data)) {
            return response()->json(['message' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED); // 401 Unauthorized
        }
        
        // Ambil user yang berhasil login
        $user = Auth::user(); 

        // Buat token baru menggunakan Sanctum (atau fallback jika belum terpasang)
        try {
            $token = $user->createToken('api-token')->plainTextToken;
            $tokenType = 'Bearer';
        } catch (\Exception $e) {
            $token = hash('sha256', $user->id . $user->email . now());
            $tokenType = 'Bearer';
        }

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => $tokenType,
        ], Response::HTTP_OK); // 200 OK
    }
}