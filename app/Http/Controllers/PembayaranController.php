<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    // Daftar transaksi yang belum dibayar
    public function daftarTagihan()
    {
        $user = Auth::user();

        $tagihan = Transaksi::where('id_user', $user->id_user)
                    ->where('status', 'pending')
                    ->with('tiket')
                    ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar tagihan tiket yang belum dibayar',
            'data' => $tagihan
        ]);
    }

    // Proses pembayaran transaksi
    public function bayar(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|integer',
            'metode'       => 'required|in:cash,transfer,qris,ewallet',
        ]);

        $user = Auth::user();

        return DB::transaction(function () use ($request, $user) {

            // ambil transaksi
            $transaksi = Transaksi::where('id_transaksi', $request->id_transaksi)
                        ->where('id_user', $user->id_user)
                        ->where('status', 'pending')
                        ->lockForUpdate()
                        ->first();

            if (!$transaksi) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaksi tidak ditemukan atau sudah dibayar.'
                ], 404);
            }

            // total bayar (sudah disimpan saat checkout)
            $totalBayar = $transaksi->total_harga;

            // simpan pembayaran
            $pembayaran = Pembayaran::create([
                'id_transaksi'     => $transaksi->id_transaksi,
                'metode_pembayaran' => $request->metode,
                'status_pembayaran' => 'lunas',
            ]);

            // update transaksi
            $transaksi->update([
                'status'     => 'paid',
                'tgl_transaksi' => now()
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Pembayaran berhasil.',
                'data' => [
                    'transaksi' => $transaksi->fresh('tiket'),
                    'pembayaran' => $pembayaran
                ]
            ]);

        });
    }

    // Riwayat pembayaran user
    public function riwayat()
    {
        $user = Auth::user();

        $riwayat = Pembayaran::with('transaksi.tiket')
                    ->whereHas('transaksi', function($q) use ($user){
                        $q->where('id_user', $user->id_user);
                    })
                    ->orderBy('id_pembayaran', 'desc')
                    ->get();

        return response()->json([
            'status' => true,
            'message' => 'Riwayat pembayaran tiket',
            'data' => $riwayat
        ]);
    }
}
