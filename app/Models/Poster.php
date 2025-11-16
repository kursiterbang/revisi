<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poster extends Model
{
    use HasFactory;

    protected $table = 'posters';
    protected $primaryKey = 'id_poster';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_film',
        'nama_poster',
        'file_path_poster',
        'keterangan',
    ];

    // Poster → Film (banyak poster → 1 film)
    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }
}