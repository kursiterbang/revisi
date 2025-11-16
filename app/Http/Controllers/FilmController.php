<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with(['posters', 'detailCasts'])->get();

        return response()->json(['data' => $films], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_film' => 'required|string|max:255',
            'durasi' => 'required|string|max:255',
            'rating_umur' => 'required|string|max:3',
            'tanggal_rilis' => 'required|date',
            'genre' => 'required|string|max:100',
            'sinopsis' => 'required|string',
            'video_url' => 'nullable|string',
        ]);

        $film = Film::create($validated);

        return response()->json([
            'message' => 'Film created successfully',
            'data' => $film,
        ], 201);
    }

    public function show($id)
    {
        $film = Film::with(['posters', 'detailCasts.cast'])
                    ->where('id_film', $id)->first();

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json(['data' => $film], 200);
    }

    public function update(Request $request, $id)
    {
        $film = Film::where('id_film', $id)->first();

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $validated = $request->validate([
            'judul_film' => 'required|string|max:255',
            'durasi' => 'required|string|max:255',
            'rating_umur' => 'required|string|max:3',
            'tanggal_rilis' => 'required|date',
            'genre' => 'required|string|max:100',
            'sinopsis' => 'required|string',
            'video_url' => 'nullable|url',
        ]);

        $film->update($validated);

        return response()->json([
            'message' => 'Film updated successfully',
            'data' => $film->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $film = Film::where('id_film', $id)->first();

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $film->delete();

        return response()->json([
            'message' => 'Film deleted successfully'
        ], 200);
    }
}
