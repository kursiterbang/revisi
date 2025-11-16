<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';
    protected $primaryKey = 'id_review';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_film',
        'id_user',
        'id_pembayaran',
        'rating',
    ];

    // ==========================
    //       RELASI REVIEW
    // ==========================

    // Review → Film (banyak review → 1 film)
    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }

    // Review → User (banyak review → 1 user)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Review → Pembayaran (banyak review → 1 pembayaran)
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }
}
