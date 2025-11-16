<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    protected $table = 'studios';
    protected $primaryKey = 'id_studio';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nomor_studio',
        'kapasitas',
    ];

    // ---- RELASI ----

    public function kursis()
    {
        return $this->hasMany(Kursi::class, 'id_studio', 'id_studio');
    }

    public function jadwalTayangs()
    {
        return $this->hasMany(Jadwal_tayang::class, 'id_studio', 'id_studio');
    }
}
