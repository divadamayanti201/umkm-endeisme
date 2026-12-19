<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    if (! Schema::hasTable('product_variants')) {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('color');
            $table->string('size');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'color', 'size']);
        });
   } else {
    Schema::table('product_variants', function (Blueprint $table) {
        if (! Schema::hasColumn('product_variants', 'color')) {
            $table->string('color')->nullable()->after('product_id');
        }
        if (! Schema::hasColumn('product_variants', 'size')) {
            $table->string('size')->nullable()->after('color');
        }
        if (! Schema::hasColumn('product_variants', 'price')) {
            $table->unsignedBigInteger('price')->default(0)->after('size');
        }
        if (! Schema::hasColumn('product_variants', 'stock')) {
            $table->unsignedInteger('stock')->default(0)->after('price');
        }
    });

    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
