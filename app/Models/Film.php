<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $table = 'films';
    protected $primaryKey = 'id_film';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'judul_film',
        'durasi',
        'rating_umur',
        'tanggal_rilis',
        'genre',
        'sinopsis',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rilis' => 'date',
        ];
    }

    // ---- RELASI ----

    // 1 film → banyak detail_cast
    public function detailCasts()
    {
        return $this->hasMany(Detail_cast::class, 'id_film', 'id_film');
    }

    // 1 film → banyak poster
    public function posters()
    {
        return $this->hasMany(Poster::class, 'id_film', 'id_film');
    }

    // 1 film → banyak jadwal_tayang
    public function jadwalTayangs()
    {
        return $this->hasMany(Jadwal_tayang::class, 'id_film', 'id_film');
    }

    // 1 film → banyak review
    public function reviews()
    {
        return $this->hasMany(Review::class, 'id_film', 'id_film');
    }

    // 1 film → banyak tiket (via jadwal tayang)
    public function tikets()
    {
        return $this->hasManyThrough(
            Tiket::class,
            Jadwal_tayang::class,
            'id_film',     // FK pada jadwal tayang
            'id_jadwal',   // FK pada tiket
            'id_film',
            'id_jadwal'
        );
    }
}
