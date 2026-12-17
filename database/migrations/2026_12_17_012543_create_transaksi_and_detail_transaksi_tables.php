<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->bigIncrements('id_transaksi');
            $table->string('kode_transaksi', 50)->unique();
            $table->unsignedBigInteger('id_user')->nullable()->index();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris'])->default('tunai');
            $table->decimal('uang_diterima', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->dateTime('tanggal_transaksi');
            $table->timestamps();

            if (Schema::hasTable('users')) {
                $table->foreign('id_user')->references('id')->on('users')->nullOnDelete();
            }
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->bigIncrements('id_detail_transaksi');
            $table->unsignedBigInteger('id_transaksi')->index();
            $table->unsignedBigInteger('id_varian')->nullable()->index();
            $table->string('nama_produk', 150);
            $table->string('desain', 100)->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('ukuran', 30)->nullable();
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('harga', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->cascadeOnDelete();

            if (Schema::hasTable('product_variants')) {
                $table->foreign('id_varian')
                    ->references('id')
                    ->on('product_variants')
                    ->nullOnDelete();
            } elseif (Schema::hasTable('varian_produk')) {
                $table->foreign('id_varian')
                    ->references('id_varian')
                    ->on('varian_produk')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
    }
};