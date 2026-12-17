<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarianProduk extends Model
{
    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'code_varian',
        'desain',
        'warna',
        'ukuran',
        'sku',
        'stok_awal',
        'stok_sisa',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'product_variant_id');
    }
}