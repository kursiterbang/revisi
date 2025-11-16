<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';
    protected $primaryKey = 'id_pelanggan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_user',
    ];

    // Relasi: 1 pelanggan dimiliki 1 user
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
