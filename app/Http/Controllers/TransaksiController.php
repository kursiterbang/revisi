<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Transaksi;
use App\Models\Tiket;
use App\Models\Jadwal_tayang;
use App\Models\Kursi;

class TransaksiController extends Controller
{
    // daftar transaksi user yang login
    public function index()
    {
        $user = Auth::user();

        $transaksi = Transaksi::with('tikets.jadwal.film')
            ->where('id_user', $user->id_user)
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar transaksi Anda',
            'data' => $transaksi
        ]);
    }

    // detail transaksi
    public function show($id_transaksi)
    {
        $user = Auth::user();

        $transaksi = Transaksi::with('tikets.jadwal.film')
            ->where('id_transaksi', $id_transaksi)
            ->where('id_user', $user->id_user)
            ->first();

        if (!$transaksi) {
            return response()->json([
                'status' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail transaksi',
            'data' => $transaksi
        ]);
    }

    // proses membuat transaksi
    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|integer',
            'kursi'     => 'required|array', // list id_kursi
        ]);

        $user = Auth::user();

        return DB::transaction(function () use ($request, $user) {

            // ambil jadwal
            $jadwal = Jadwal_tayang::with('film')
                ->where('id_jadwal', $request->id_jadwal)
                ->first();

            if (!$jadwal) {
                return response()->json([
                    'status' => false,
                    'message' => 'Jadwal tidak ditemukan'
                ], 404);
            }

            // cek kursi2 valid atau tidak
            $kursi_list = Kursi::whereIn('id_kursi', $request->kursi)
                                ->where('id_studio', $jadwal->id_studio)
                                ->lockForUpdate()
                                ->get();

            if (count($kursi_list) != count($request->kursi)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Terdapat kursi yang tidak valid / tidak tersedia'
                ], 422);
            }

            // cek kursi masih tersedia
            foreach ($kursi_list as $k) {
                if ($k->status == 'booked') {
                    return response()->json([
                        'status' => false,
                        'message' => "Kursi {$k->kode_kursi} sudah terisi"
                    ], 409);
                }
            }

            // hitung total harga
            $harga_satuan = 50000; // bisa diambil dari jadwal/film
            $total = $harga_satuan * count($kursi_list);

            // buat transaksi
            $transaksi = Transaksi::create([
                'id_user' => $user->id_user,
                'tanggal_transaksi' => now(),
                'status' => 'pending',
                'total_harga' => $total,
            ]);

            // buat tiket (perbaikan disini)
            foreach ($kursi_list as $kursi) {
                Tiket::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_jadwal' => $jadwal->id_jadwal,
                    'id_film' => $jadwal->id_film,
                    'id_kursi' => $kursi->id_kursi,
                    'harga_tiket' => $harga_satuan, // FIXED
                ]);

                $kursi->update(['status' => 'booked']);
            }

            $transaksi = $transaksi->fresh('tikets');

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil dibuat',
                'data' => $transaksi
            ], 201);
        });
    }

    // batalkan transaksi (hanya jika pending)
    public function cancel($id_transaksi)
    {
        $user = Auth::user();

        return DB::transaction(function () use ($id_transaksi, $user) {

            $transaksi = Transaksi::with('tikets')
                ->where('id_transaksi', $id_transaksi)
                ->where('id_user', $user->id_user)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            if (!$transaksi) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaksi tidak ditemukan atau tidak dapat dibatalkan'
                ], 404);
            }

            foreach ($transaksi->tikets as $t) {
                $t->kursi->update(['status' => 'available']);
            }

            Tiket::where('id_transaksi', $transaksi->id_transaksi)->delete();

            $transaksi->update(['status' => 'canceled']);

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil dibatalkan'
            ]);
        });
    }

    public function tikets($id_transaksi)
    {
        $user = Auth::user();

        $tikets = Tiket::with([
                'jadwal.film',
                'jadwal.studio',
                'kursi'
            ])
            ->where('id_transaksi', $id_transaksi)
            ->whereHas('transaksi', function($q) use ($user) {
                $q->where('id_user', $user->id_user)
                ->where('status', 'paid');
            })
            ->get();

        if ($tikets->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Tiket tidak ditemukan atau belum dibayar.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'E-Tiket ditemukan',
            'data' => $tikets
        ]);
    }
}
