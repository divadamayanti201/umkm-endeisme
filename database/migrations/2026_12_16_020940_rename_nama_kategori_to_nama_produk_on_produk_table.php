<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn('produk', 'nama_kategori') &&
            !Schema::hasColumn('produk', 'nama_produk')
        ) {
            Schema::table('produk', function (Blueprint $table) {
                $table->renameColumn('nama_kategori', 'nama_produk');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasColumn('produk', 'nama_produk') &&
            !Schema::hasColumn('produk', 'nama_kategori')
        ) {
            Schema::table('produk', function (Blueprint $table) {
                $table->renameColumn('nama_produk', 'nama_kategori');
            });
        }
    }
};
