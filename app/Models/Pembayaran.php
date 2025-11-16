<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_transaksi',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    // ==========================
    //         RELASI
    // ==========================

    // Pembayaran → Transaksi (1 pembayaran → 1 transaksi)
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    // Pembayaran → Review (1 pembayaran bisa punya banyak review)
    public function reviews()
    {
        return $this->hasMany(Review::class, 'id_pembayaran', 'id_pembayaran');
    }
}
