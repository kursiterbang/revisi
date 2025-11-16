<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::with('kursis')->get();

        return response()->json(['data' => $studios], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_studio' => 'required|integer|min:1',
            'kapasitas'    => 'required|integer|min:1',
        ]);

        $studio = Studio::create($validated);

        return response()->json([
            'message' => 'Studio created successfully',
            'data'    => $studio,
        ], 201);
    }

    public function show($id)
    {
        $studio = Studio::with('kursis')->where('id_studio', $id)->first();

        if (!$studio) {
            return response()->json(['message' => 'Studio not found'], 404);
        }

        return response()->json(['data' => $studio], 200);
    }

    public function update(Request $request, $id)
    {
        $studio = Studio::where('id_studio', $id)->first();

        if (!$studio) return response()->json(['message' => 'Studio not found'], 404);

        $validated = $request->validate([
            'nomor_studio' => 'required|integer|min:1',
            'kapasitas'    => 'required|integer|min:1',
        ]);

        $studio->update($validated);

        return response()->json([
            'message' => 'Studio updated successfully',
            'data'    => $studio->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $studio = Studio::where('id_studio', $id)->first();

        if (!$studio) return response()->json(['message' => 'Studio not found'], 404);

        $studio->delete();

        return response()->json(['message' => 'Studio deleted successfully'], 200);
    }
}
