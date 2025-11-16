<?php

namespace App\Http\Controllers;

use App\Models\Jadwal_tayang;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Jadwal_tayangController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal_tayang::with(['film', 'studio'])->get();

        return response()->json(['data' => $jadwals], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_film'    => 'required|integer|exists:films,id_film',
            'id_studio'  => 'required|integer|exists:studios,id_studio',
            'tanggal_tayang' => 'required|date',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required',
        ]);

        $jadwal = Jadwal_tayang::create($validated);

        return response()->json([
            'message' => 'Jadwal tayang created successfully',
            'data'    => $jadwal,
        ], 201);
    }

    public function show($id)
    {
        $jadwal = Jadwal_tayang::with(['film','studio'])
                    ->where('id_jadwal', $id)->first();

        if (!$jadwal) return response()->json(['message' => 'Jadwal not found'], 404);

        return response()->json(['data' => $jadwal], 200);
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal_tayang::where('id_jadwal', $id)->first();

        if (!$jadwal) return response()->json(['message' => 'Jadwal not found'], 404);

        $validated = $request->validate([
            'id_film'    => 'required|integer|exists:films,id_film',
            'id_studio'  => 'required|integer|exists:studios,id_studio',
            'tanggal_tayang' => 'required|date',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required',
        ]);

        $jadwal->update($validated);

        return response()->json([
            'message' => 'Jadwal tayang updated successfully',
            'data'    => $jadwal->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $jadwal = Jadwal_tayang::where('id_jadwal', $id)->first();

        if (!$jadwal) return response()->json(['message' => 'Jadwal not found'], 404);

        $jadwal->delete();

        return response()->json(['message' => 'Jadwal tayang deleted successfully'], 200);
    }
}
