<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TiketController extends Controller
{
    public function index()
    {
        $tikets = Tiket::with(['transaksi', 'jadwal.film', 'kursi'])->get();

        return response()->json(['data' => $tikets], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_transaksi' => 'required|integer|exists:transaksis,id_transaksi',
            'id_jadwal'    => 'required|integer|exists:jadwal_tayangs,id_jadwal',
            'id_kursi'     => 'required|integer|exists:kursis,id_kursi',
            'harga_tiket'  => 'required|numeric|min:0',
        ]);

        $tiket = Tiket::create($validated);

        return response()->json([
            'message' => 'Tiket created successfully',
            'data'    => $tiket,
        ], 201);
    }

    public function show($id)
    {
        $tiket = Tiket::with(['transaksi', 'jadwal_tayang.film', 'kursi'])
                    ->where('id_tiket', $id)->first();

        if (!$tiket) return response()->json(['message' => 'Tiket not found'], 404);

        return response()->json(['data' => $tiket], 200);
    }

    public function update(Request $request, $id)
    {
        $tiket = Tiket::where('id_tiket', $id)->first();

        if (!$tiket) return response()->json(['message' => 'Tiket not found'], 404);

        $validated = $request->validate([
            'id_transaksi' => 'required|integer|exists:transaksis,id_transaksi',
            'id_jadwal'    => 'required|integer|exists:jadwal_tayangs,id_jadwal',
            'id_kursi'     => 'required|integer|exists:kursis,id_kursi',
            'harga_tiket'  => 'required|numeric|min:0',
        ]);

        $tiket->update($validated);

        return response()->json([
            'message' => 'Tiket updated successfully',
            'data'    => $tiket->fresh(),
        ], 200);
    }

    public function destroy($id)
    {
        $tiket = Tiket::where('id_tiket', $id)->first();

        if (!$tiket) return response()->json(['message' => 'Tiket not found'], 404);

        $tiket->delete();

        return response()->json(['message' => 'Tiket deleted successfully'], 200);
    }
}
