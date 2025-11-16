<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Review;
use App\Models\Pembayaran;
use App\Models\Transaksi;

class ReviewController extends Controller
{
    // daftar review user
    public function myReviews()
    {
        $user = Auth::user();

        $reviews = Review::with('film')
            ->where('id_user', $user->id_user)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar review kamu',
            'data' => $reviews
        ]);
    }

    // tambah review
    public function addReview(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'id_film' => 'required|integer',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        return DB::transaction(function () use ($user, $request) {

            // cek apakah user pernah bayar tiket film ini
            $pembayaran = Pembayaran::whereHas('transaksi', function($q) use ($user, $request) {
                    $q->where('id_user', $user->id_user);
                })
                ->where('status_pembayaran', 'lunas')
                ->whereHas('transaksi.tiket', function($q) use ($request) {
                    $q->where('id_film', $request->id_film);
                })
                ->first();

            if (!$pembayaran) {
                return response()->json([
                    'status' => false,
                    'message' => 'Kamu belum membeli tiket film ini.'
                ], 403);
            }

            // cek user sudah pernah review film ini
            $exist = Review::where('id_user', $user->id_user)
                ->where('id_film', $request->id_film)
                ->exists();

            if ($exist) {
                return response()->json([
                    'status' => false,
                    'message' => 'Kamu sudah mereview film ini.'
                ], 409);
            }

            // simpan review baru
            $review = Review::create([
                'id_film'        => $request->id_film,
                'id_user'        => $user->id_user,
                'id_pembayaran'  => $pembayaran->id_pembayaran,
                'rating'         => $request->rating,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Review berhasil disimpan.',
                'data' => $review
            ]);
        });
    }

    // update review
    public function updateReview(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'id_review' => 'required|integer',
            'rating'    => 'required|integer|min:1|max:5',
        ]);

        $review = Review::where('id_review', $request->id_review)
            ->where('id_user', $user->id_user)
            ->first();

        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan.'
            ], 404);
        }

        $review->update([
            'rating' => $request->rating
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Review berhasil diperbarui.',
            'data' => $review
        ]);
    }

    // hapus review
    public function deleteReview($id_review)
    {
        $user = Auth::user();

        $review = Review::where('id_review', $id_review)
            ->where('id_user', $user->id_user)
            ->first();

        if (!$review) {
            return response()->json([
                'status' => false,
                'message' => 'Review tidak ditemukan.'
            ], 404);
        }

        $review->delete();

        return response()->json([
            'status' => true,
            'message' => 'Review berhasil dihapus.'
        ]);
    }

    // list review film tertentu
    public function listByFilm($id_film)
    {
        $reviews = Review::with('user')
            ->where('id_film', $id_film)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Review untuk film ini',
            'data' => $reviews
        ]);
    }
}
