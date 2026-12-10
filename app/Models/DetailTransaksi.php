<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail_transaksi';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'id_varian',
        'nama_produk',
        'desain',
        'warna',
        'ukuran',
        'jumlah',
        'harga',
        'subtotal',
    ];
    public function transaksi()
{
    return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
}

public function varian()
{
    return $this->belongsTo(VarianProduk::class, 'id_varian', 'id_varian');
}
}
