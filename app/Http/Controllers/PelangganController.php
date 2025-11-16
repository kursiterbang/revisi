<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    // lihat profil
    public function show()
    {
        $user = Auth::user();
        return response()->json([
            'status' => true,
            'message' => 'Profil pelanggan',
            'data' => $user
        ]);
    }

    // update profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'gambar_profil' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => $user
        ]);
    }

    // hapus akun
    public function destroy()
    {
        $user = Auth::user();
        $user->delete();

        // Revoke semua token Sanctum
        $user->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Akun pelanggan berhasil dihapus'
        ]);
    }
}
