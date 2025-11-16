<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'no_telp'        => 'required|string|max:20',
            'email'          => 'required|string|email|max:255|unique:users,email',
            'password'       => 'required|string|min:8',
            'tanggal_lahir'  => 'required|date',
            'gambar_profil'   => 'nullable|string',
        ]);

        // 1. insert ke tabel users
        $user = User::create([
            'nama'          => $request->nama,
            'no_telp'       => $request->no_telp,
            'email'         => $request->email,
            'password'      => $request->password,  // sudah otomatis di-hash lewat cast: 'hashed'
            'tanggal_lahir' => $request->tanggal_lahir,
            'gambar_profil'  => $request->gambar_profil,
        ]);

        // 2. insert ke tabel admins
        $admin = Admin::create([
            'id_user' => $user->id_user,
        ]);

        // 3. buat token untuk login otomatis
        $token = $user->createToken('Personal Access Token', ['admin'])->plainTextToken;

        return response()->json([
            'user'    => $user,
            'admin'   => $admin,
            'token'   => $token,
            'message' => 'Admin registered successfully',
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah',
            ], 401);
        }

        // Cek apakah user adalah admin
        if (!$user->admin) {
            return response()->json([
                'message' => 'Akun ini bukan admin',
            ], 403);
        }

        // Generate token sanctum
        $token = $user->createToken('Personal Access Token', ['admin'])->plainTextToken;

        return response()->json([
            'message'   => 'Login admin berhasil',
            'user'      => $user,
            'admin' => $user->admin,
            'token'     => $token,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ], 200);
    }
}
