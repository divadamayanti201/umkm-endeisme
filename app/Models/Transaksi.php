<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'id_user',
        'total_harga',
        'diskon',
        'total_bayar',
        'metode_pembayaran',
        'uang_diterima',
        'kembalian',
        'tanggal_transaksi',
    ];
    public function user()
{
    return $this->belongsTo(User::class, 'id_user', 'id_user');
}

public function detail()
{
    return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
}
}
