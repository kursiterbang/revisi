<?php

namespace App\Http\Controllers;

use App\Models\Cast;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CastController extends Controller
{
    public function index()
    {
        $casts = Cast::all();

        return response()->json(['data' => $casts], 200);
    }

    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'nama_cast' => 'required|string|max:150',
            'cast_profile' => 'nullable|string',
        ]);

        $cast = Cast::create($validated);

        return response()->json([
            'message' => 'Cast created successfully',
            'data' => $cast,
        ], 201);
    }

    public function show($id)
    {
        $cast = Cast::where('id_cast', $id)->first();

        if (!$cast) {
            return response()->json(['message' => 'Cast not found'], 404);
        }

        return response()->json(['data' => $cast], 200);
    }

    public function update(Request $request, $id)
    {
        $cast = Cast::where('id_cast', $id)->first();

        if (!$cast) {
            return response()->json(['message' => 'Cast not found'], 404);

        }

        $validated = $request->validate([
            'nama_cast' => 'required|string|max:150',
            'cast_profile' => 'nullable|string',
        ]);

        $cast->update($validated);

        return response()->json([
            'message' => 'Cast updated successfully',
            'data' => $cast->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $cast = Cast::where('id_cast', $id)->first();

        if (!$cast) {
            return response()->json(['message' => 'Cast not found'], 404);
        }

        $cast->delete();

        return response()->json([
            'message' => 'Cast deleted successfully'
        ], 200);
    }
}
