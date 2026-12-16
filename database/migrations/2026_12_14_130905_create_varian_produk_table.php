<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian_produk', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('id_produk')
                ->nullable()
                ->constrained('produk', 'id_produk')
                ->cascadeOnDelete();
            $table->string('code_varian', 50)->nullable();
            $table->string('desain', 100)->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('ukuran', 50)->nullable();
            $table->unsignedInteger('stok')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_produk');
    }
};