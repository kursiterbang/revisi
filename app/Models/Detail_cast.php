<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_cast extends Model
{
    use HasFactory;

    protected $table = 'detail_casts';
    protected $primaryKey = 'id_detail_cast';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_cast',
        'id_film',
        'role_cast',
    ];

    /**
     * Relasi ke tabel casts
     * 1 detail_cast belongsTo 1 cast
     */
    public function cast()
    {
        return $this->belongsTo(Cast::class, 'id_cast', 'id_cast');
    }

    /**
     * Relasi ke tabel films
     * 1 detail_cast belongsTo 1 film
     */
    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }
}
