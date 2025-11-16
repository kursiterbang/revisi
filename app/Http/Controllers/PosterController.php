<?php

namespace App\Http\Controllers;

use App\Models\Poster;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PosterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posters = Poster::with('film')->get();

        return response()->json([
            'data' => $posters
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_film'        => 'required|integer|exists:films,id_film',
            'nama_poster'    => 'required|string|max:255',
            'file_path_poster' => 'required|string|max:255',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $poster = Poster::create($validated);

        return response()->json([
            'message' => 'Poster created successfully',
            'data'    => $poster,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $poster = Poster::with('film')->where('id_poster', $id)->first();

        if (!$poster) {
            return response()->json(['message' => 'Poster not found'], 404);
        }

        return response()->json([
            'data' => $poster
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $poster = Poster::where('id_poster', $id)->first();

        if (!$poster) {
            return response()->json(['message' => 'Poster not found'], 404);
        }

        $validated = $request->validate([
            'id_film'        => 'required|integer|exists:films,id_film',
            'nama_poster'    => 'required|string|max:255',
            'file_path_poster' => 'required|string|max:255',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $poster->update($validated);

        return response()->json([
            'message' => 'Poster updated successfully',
            'data'    => $poster->fresh(),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $poster = Poster::where('id_poster', $id)->first();

        if (!$poster) {
            return response()->json(['message' => 'Poster not found'], 404);
        }

        $poster->delete();

        return response()->json([
            'message' => 'Poster deleted successfully'
        ], 200);
    }
}
