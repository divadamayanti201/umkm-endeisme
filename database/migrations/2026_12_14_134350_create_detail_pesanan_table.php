<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail_pesanan');
            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete();
            $table->foreignId('id_varian')
                ->nullable()
                ->constrained('varian_produk', 'id_varian')
                ->nullOnDelete();
            $table->string('nama_produk', 255)->nullable();
            $table->string('desain', 100)->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('ukuran', 50)->nullable();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};