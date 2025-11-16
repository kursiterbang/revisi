<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cast extends Model
{
    use HasFactory;

    protected $table = 'casts';
    protected $primaryKey = 'id_cast';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_cast',
        'cast_profile',
    ];

    // Relasi ke detail_casts (1 cast → banyak detail_cast)
    public function detailCasts()
    {
        return $this->hasMany(Detail_cast::class, 'id_cast', 'id_cast');
    }
}
