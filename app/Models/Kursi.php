<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    use HasFactory;

    protected $table = 'kursis';
    protected $primaryKey = 'id_kursi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_studio',
        'kode_kursi',
        'status',
    ];

    // ---- RELASI ----

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio', 'id_studio');
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'id_kursi', 'id_kursi');
    }
}
