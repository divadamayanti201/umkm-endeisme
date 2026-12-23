<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    const UPDATED_AT = null;
    protected $table = 'categories';
     
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];
    
    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'category_id');
    }
}