<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Get user profile + relasi (admin/pelanggan)
     */
    public function show(Request $request)
    {
        $user = $request->user()->load([
            'admin',
            'pelanggan',
        ]);

        return response()->json([
            'message' => 'Profile fetched successfully',
            'data'    => $user,
        ], 200);
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'no_telp' => 'sometimes|string|max:50',
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'tanggal_lahir' => 'sometimes|date',
            'user_profile'  => 'sometimes|nullable|string',
        ]);

        $user->fill($validated)->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'data'    => $user->fresh(),
        ], 200);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'message' => 'Password lama salah',
            ], 400);
        }

        $user->update([
            'password' => $request->password_baru,  // otomatis hash karena di $casts
        ]);

        return response()->json([
            'message' => 'Password berhasil diubah',
        ], 200);
    }

    /**
     * Get all transaksi milik user
     */
    public function transaksi(Request $request)
    {
        $user = $request->user();

        $transaksis = $user->transaksis()->with([
            'pembayaran',
            'tikets.jadwalTayang.film',
            'tikets.kursi.studio',
        ])->get();

        return response()->json([
            'message' => 'Data transaksi berhasil diambil',
            'data'    => $transaksis,
        ]);
    }

    /**
     * Get semua review user
     */
    public function reviews(Request $request)
    {
        $user = $request->user();

        $reviews = $user->reviews()->with('film')->get();

        return response()->json([
            'message' => 'Data review berhasil diambil',
            'data'    => $reviews,
        ]);
    }

    /**
     * Get semua tiket user (via transaksi)
     */
    public function tikets(Request $request)
    {
        $user = $request->user();

        $tiket = $user->tikets()->with([
            'jadwalTayang.film',
            'jadwalTayang.studio',
            'kursi'
        ])->get();

        return response()->json([
            'message' => 'Data tiket berhasil diambil',
            'data'    => $tiket,
        ]);
    }
}
