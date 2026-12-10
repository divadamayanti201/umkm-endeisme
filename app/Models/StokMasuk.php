<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';

    public $timestamps = false;

    protected $fillable = [
        'id_varian',
        'id_user',
        'jumlah',
        'tanggal_masuk',
        'keterangan',
    ];
    public function varian()
{
    return $this->belongsTo(VarianProduk::class, 'id_varian', 'id_varian');
}

public function user()
{
    return $this->belongsTo(User::class, 'id_user', 'id_user');
}
}
