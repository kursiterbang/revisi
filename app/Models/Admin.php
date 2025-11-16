<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admins';
    protected $primaryKey = 'id_admin';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_user',
    ];

    // Relasi: 1 admin dimiliki 1 user
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
