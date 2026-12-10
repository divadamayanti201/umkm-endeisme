<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'no_hp',
        'catatan',
        'status_pesanan',
    ];
    public function detail()
{
    return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
}
}
