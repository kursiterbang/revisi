<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_user',
        'tanggal_transaksi',
        'status',
        'total_harga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
        ];
    }

    // ==========================
    //         RELASI
    // ==========================

    // Transaksi → User (banyak transaksi → 1 user)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Transaksi → Tiket (1 transaksi → banyak tiket)
    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'id_transaksi', 'id_transaksi');
    }

    // Transaksi → Pembayaran (1 transaksi → 1 pembayaran)
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_transaksi', 'id_transaksi');
    }
}
