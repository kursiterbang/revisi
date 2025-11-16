<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PelangganAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'tanggal_lahir' => 'required|date',
            'gambar_profil' => 'nullable|string',
        ]);

        // Create User
        $user = User::create([
            'nama'           => $request->nama,
            'no_telp'        => $request->no_telp,
            'email'          => $request->email,
            'password'       => $request->password, // auto hash karena cast
            'tanggal_lahir'  => $request->tanggal_lahir,
            'gambar_profil'   => $request->gambar_profil,
        ]);

        // Buat pelanggan (one-to-one)
        $pelanggan = Pelanggan::create([
            'id_user' => $user->id_user
        ]);

        // Token sanctum dengan ability “pelanggan”
        $token = $user->createToken('Customer Token', ['pelanggan'])->plainTextToken;

        return response()->json([
            'message'   => 'Pelanggan registered successfully',
            'user'      => $user,
            'pelanggan' => $pelanggan,
            'token'     => $token,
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

        // Cek apakah user adalah pelanggan
        if (!$user->pelanggan) {
            return response()->json([
                'message' => 'Akun ini bukan pelanggan',
            ], 403);
        }

        // Generate token sanctum
        $token = $user->createToken('Customer Token', ['pelanggan'])->plainTextToken;

        return response()->json([
            'message'   => 'Login pelanggan berhasil',
            'user'      => $user,
            'pelanggan' => $user->pelanggan,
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
