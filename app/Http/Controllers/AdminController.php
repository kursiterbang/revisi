<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // assuming admin is stored in users table

class AdminController extends Controller
{
    // lihat profil admin
    public function show()
    {
        $admin = Auth::user();
        return response()->json([
            'status' => true,
            'message' => 'Profil admin',
            'data' => $admin
        ]);
    }

    // update profil admin
    public function update(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'nama' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'user_profile' => 'nullable|string|max:255',
        ]);

        $admin->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Profil admin berhasil diperbarui',
            'data' => $admin
        ]);
    }

    // hapus akun admin
    public function destroy()
    {
        $admin = Auth::user();
        $admin->delete();

        // Revoke semua token Sanctum
        $admin->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Akun admin berhasil dihapus'
        ]);
    }
}
