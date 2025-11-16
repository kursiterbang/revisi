<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * LOGIN USER (Admin / Pelanggan)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Jika user tidak ditemukan atau password salah
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Tentukan role user berdasarkan ERD
        if ($user->admin()->exists()) {
            $role = 'admin';
        } elseif ($user->pelanggan()->exists()) {
            $role = 'pelanggan';
        } else {
            return response()->json([
                'message' => 'User tidak memiliki role (admin/pelanggan)',
            ], 400);
        }

        // Generate Sanctum Token
        $token = $user->createToken('Personal Access Token', [$role])->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'detail'  => $user,
            'role'    => $role,
            'token'   => $token,
        ]);
    }

    /**
     * LOGOUT USER
     */
    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout berhasil'
            ]);
        }

        return response()->json([
            'message' => 'Belum login'
        ], 401);
    }
}
