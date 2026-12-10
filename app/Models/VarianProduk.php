<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduk extends Model
{
    protected $table = 'varian_produk';
    protected $primaryKey = 'id_varian';

    protected $fillable = [
        'id_produk',
        'kode_varian',
        'desain',
        'warna',
        'ukuran',
        'stok',
    ];
    public function produk()
{
    return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
}

public function stokMasuk()
{
    return $this->hasMany(StokMasuk::class, 'id_varian', 'id_varian');
}

public function riwayatStok()
{
    return $this->hasMany(RiwayatStok::class, 'id_varian', 'id_varian');
}

public function detailTransaksi()
{
    return $this->hasMany(DetailTransaksi::class, 'id_varian', 'id_varian');
}

public function detailPesanan()
{
    return $this->hasMany(DetailPesanan::class, 'id_varian', 'id_varian');
}
}
