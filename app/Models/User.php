<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'no_telp',
        'email',
        'password',
        'tanggal_lahir',
        'gambar_profil',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'password' => 'hashed',
        ];
    }

    // ==========================
    // 🟦 RELASI USER DI ERD
    // ==========================

    // 1 user → 1 admin (jika user adalah admin)
    public function admin()
    {
        return $this->hasOne(Admin::class, 'id_user', 'id_user');
    }

    // 1 user → 1 customer (jika user adalah customer)
    public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'id_user', 'id_user');
    }


    // 1 user → banyak transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }

    // 1 user → banyak review
    public function reviews()
    {
        return $this->hasMany(Review::class, 'id_user', 'id_user');
    }

    // 1 user → banyak tiket (melalui transaksi)
    // MANY THROUGH (opsional)
    public function tikets()
    {
        return $this->hasManyThrough(
            Tiket::class,            // tabel tujuan
            Transaksi::class,        // tabel perantara
            'id_user',               // FK di transaksi
            'id_transaksi',          // FK di tiket
            'id_user',               // PK user
            'id_transaksi'           // PK transaksi
        );
    }
}
