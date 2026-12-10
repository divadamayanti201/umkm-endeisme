<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    public function stokMasuk()
{
    return $this->hasMany(StokMasuk::class, 'id_user', 'id_user');
}

public function riwayatStok()
{
    return $this->hasMany(RiwayatStok::class, 'id_user', 'id_user');
}

public function transaksi()
{
    return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
}
}
