<?php

namespace App\Http\Controllers;

use App\Models\Detail_cast;
use App\Models\Cast;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Film;
class Detail_castController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = Detail_cast::with(['cast', 'film'])->get();

        return response()->json([
            'data' => $details,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'id_cast' => 'required|integer',
        'id_film' => 'required|integer',
        'role_cast' => 'required|string|max:150'
    ]);

    $cast = Cast::where('id_cast', $request->id_cast)->first();
    $film = Film::where('id_film', $request->id_film)->first();

    if (!$cast) {
        return response()->json([
            'status' => false,
            'message' => "Cast dengan ID {$request->id_cast} tidak ditemukan",
        ], 404);
    }

    if (!$film) {
        return response()->json([
            'status' => false,
            'message' => "Film dengan ID {$request->id_film} tidak ditemukan",
        ], 404);
    }

    $detail = Detail_cast::create([
        'id_cast' => $request->id_cast,
        'id_film' => $request->id_film,
        'role_cast' => $request->role_cast,
    ]);

    return response()->json([
        'message' => 'Detail cast created successfully',
        'data' => $detail,
    ], 201);
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detail = Detail_cast::with(['cast', 'film'])
                    ->where('id_detail_cast', $id)
                    ->first();

        if (!$detail) {
            return response()->json([
                'message' => 'Detail cast not found'
            ], 404);
        }

        return response()->json([
            'data' => $detail,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $detail = Detail_cast::where('id_detail_cast', $id)->first();

        if (!$detail) {
            return response()->json([
                'message' => 'Detail cast not found'
            ], 404);
        }

        $validated = $request->validate([
            'id_cast' => 'required|integer|exists:casts,id_cast',
            'id_film' => 'required|integer|exists:films,id_film',
            'role_cast' => 'required|string|max:150',
        ]);

        $detail->update($validated);

        return response()->json([
            'message' => 'Detail cast updated successfully',
            'data'    => $detail->fresh(),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail = Detail_cast::where('id_detail_cast', $id)->first();

        if (!$detail) {
            return response()->json([
                'message' => 'Detail cast not found'
            ], 404);
        }

        $detail->delete();

        return response()->json([
            'message' => 'Detail cast deleted successfully'
        ], 200);
    }
}
