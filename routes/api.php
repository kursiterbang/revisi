<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// AUTH
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\PelangganAuthController;

// PROFILE / ROLE
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;

// BIOSKOP CRUD
use App\Http\Controllers\FilmController;
use App\Http\Controllers\CastController;
use App\Http\Controllers\Detail_castController;
use App\Http\Controllers\PosterController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\KursiController;
use App\Http\Controllers\Jadwal_tayangController;

// TRANSAKSI & FITUR LAIN
use App\Http\Controllers\TiketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ReviewController;


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Auth Pelanggan
Route::post('/register', [PelangganAuthController::class, 'register']);
Route::post('/login', [PelangganAuthController::class, 'login']);

// Auth Admin
Route::post('/admin/register', [AdminAuthController::class, 'register']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// FILM
Route::get('/film', [FilmController::class, 'index']);
Route::get('/film/{id_film}', [FilmController::class, 'show']);

// JADWAL TAYANG
Route::get('/jadwal', [Jadwal_tayangController::class, 'index']);
Route::get('/jadwal/{id_jadwal}', [Jadwal_tayangController::class, 'show']);

// POSTER
Route::get('/poster', [PosterController::class, 'index']);

// STUDIO
Route::get('/studio', [StudioController::class, 'index']);

// KURSI
Route::get('/kursi', [KursiController::class, 'index']);

// CAST
Route::get('/cast', [CastController::class, 'index']);

// TIKET
Route::get('/tiket', [TiketController::class, 'index']);

//DETAIL CAST
Route::get('/cast/detail',[Detail_castController::class,'index']);
/*
|--------------------------------------------------------------------------
| PELANGGAN ROUTES (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->prefix('user')->group(function () {

    // PROFILE
    Route::get('/me', [PelangganController::class, 'show']);
    Route::post('/me/update', [PelangganController::class, 'update']);
    Route::delete('/me/delete', [PelangganController::class, 'destroy']);

    // LOGOUT
    Route::post('/logout', [PelangganAuthController::class, 'logout']);

    // TRANSAKSI
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/{id_transaksi}', [TransaksiController::class, 'show']);
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    Route::post('/transaksi/cancel/{id_transaksi}', [TransaksiController::class, 'cancel']);
    Route::get('/transaksi/{id_transaksi}/tiket', [TransaksiController::class, 'tiket']);

    // PEMBAYARAN
    Route::post('/pembayaran/bayar', [PembayaranController::class, 'bayar']);
    Route::get('/pembayaran/riwayat', [PembayaranController::class, 'riwayat']);

    // REVIEW
    Route::get('/review/me', [ReviewController::class, 'myReviews']);
    Route::post('/review', [ReviewController::class, 'addReview']);
    Route::put('/review', [ReviewController::class, 'updateReview']);
    Route::delete('/review/{id_review}', [ReviewController::class, 'deleteReview']);
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {

    // PROFILE
    Route::get('/me', [AdminController::class, 'show']);
    Route::post('/me/update', [AdminController::class, 'update']);
    Route::delete('/me/delete', [AdminController::class, 'destroy']);

    // LOGOUT
    Route::post('/logout', [AdminAuthController::class, 'logout']);

    /*
    |-----------------------------------------
    |  MASTER DATA BIOSKOP (FULL CRUD)
    |-----------------------------------------
    */

    // FILM
    Route::post('/film', [FilmController::class, 'store']);
    Route::post('/film/{id_film}', [FilmController::class, 'update']);
    Route::delete('/film/{id_film}', [FilmController::class, 'destroy']);

    // DETAIL CAST
    Route::post('cast/detail', [Detail_castController::class, 'store']);
    Route::post('/cast/detail/{id}', [Detail_castController::class, 'update']);
    Route::delete('/cast/detail/{id}', [Detail_castController::class, 'destroy']);
    
    // CAST
    Route::post('/cast', [CastController::class, 'store']);
    Route::post('/cast/{id_cast}', [CastController::class, 'update']);
    Route::delete('/cast/{id_cast}', [CastController::class, 'destroy']);

    // POSTER
    Route::post('/poster', [PosterController::class, 'store']);
    Route::post('/poster/{id_poster}', [PosterController::class, 'update']);
    Route::delete('/poster/{id_poster}', [PosterController::class, 'destroy']);

    // STUDIO
    Route::post('/studio', [StudioController::class, 'store']);
    Route::post('/studio/{id_studio}', [StudioController::class, 'update']);
    Route::delete('/studio/{id_studio}', [StudioController::class, 'destroy']);

    // KURSI
    Route::post('/kursi', [KursiController::class, 'store']);
    Route::post('/kursi/{id_kursi}', [KursiController::class, 'update']);
    Route::delete('/kursi/{id_kursi}', [KursiController::class, 'destroy']);

    // JADWAL TAYANG
    Route::post('/jadwal', [Jadwal_tayangController::class, 'store']);
    Route::post('/jadwal/{id_jadwal}', [Jadwal_tayangController::class, 'update']);
    Route::delete('/jadwal/{id_jadwal}', [Jadwal_tayangController::class, 'destroy']);

    // OPTIONAL: tiket data viewer
    Route::get('/tiket', [TiketController::class, 'index']);
    Route::get('/tiket/{id}', [TiketController::class, 'show']);
});


/*
|--------------------------------------------------------------------------
| DEFAULT FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return response()->json([
        'status' => false,
        'message' => 'Route tidak ditemukan'
    ], 404);
});
