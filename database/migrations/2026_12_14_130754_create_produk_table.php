<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_kategori')
                ->nullable()
                ->constrained('kategori', 'id_kategori')
                ->nullOnDelete();
            $table->string('nama_kategori', 150)->nullable();
            $table->string('kode_produk', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2)->default(0);
            $table->string('foto', 255)->nullable();
            $table->string('status', 50)->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};