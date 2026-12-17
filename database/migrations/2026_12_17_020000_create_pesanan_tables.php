<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pesanan')->unique();
                $table->string('nama_pelanggan');
                $table->string('no_hp')->nullable();
                $table->text('alamat')->nullable();
                $table->unsignedBigInteger('total_bayar')->default(0);
                $table->string('status_pesanan', 30)->default('pending');
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_id')
                    ->constrained('pesanan')
                    ->cascadeOnDelete();
                $table->unsignedBigInteger('varian_id')->nullable();
                $table->string('nama_produk')->nullable();
                $table->integer('jumlah')->default(1);
                $table->unsignedBigInteger('harga')->default(0);
                $table->unsignedBigInteger('subtotal')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};