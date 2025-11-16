<?php

namespace App\Http\Controllers;

use App\Models\Kursi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KursiController extends Controller
{
    public function index()
    {
        $kursis = Kursi::with('studio')->get();

        return response()->json(['data' => $kursis], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_studio'  => 'required|integer|exists:studios,id_studio',
            'kode_kursi' => 'required|string|max:50',
            'status'     => 'required|string|max:50',
        ]);

        $kursi = Kursi::create($validated);

        return response()->json([
            'message' => 'Kursi created successfully',
            'data'    => $kursi,
        ], 201);
    }

    public function show($id)
    {
        $kursi = Kursi::with('studio')->where('id_kursi', $id)->first();

        if (!$kursi) return response()->json(['message' => 'Kursi not found'], 404);

        return response()->json(['data' => $kursi], 200);
    }

    public function update(Request $request, $id)
    {
        $kursi = Kursi::where('id_kursi', $id)->first();

        if (!$kursi) return response()->json(['message' => 'Kursi not found'], 404);

        $validated = $request->validate([
            'id_studio'  => 'required|integer|exists:studios,id_studio',
            'kode_kursi' => 'required|string|max:50',
            'status'     => 'required|string|max:50',
        ]);

        $kursi->update($validated);

        return response()->json([
            'message' => 'Kursi updated successfully',
            'data'    => $kursi->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $kursi = Kursi::where('id_kursi', $id)->first();

        if (!$kursi) return response()->json(['message' => 'Kursi not found'], 404);

        $kursi->delete();

        return response()->json(['message' => 'Kursi deleted successfully'], 200);
    }
}
