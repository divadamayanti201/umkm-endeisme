<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = Schema::hasTable('product_variants') ? 'product_variants' : 'varian_produk';
        $colName = Schema::hasColumn($tableName, 'price') ? 'price' : 'harga';

        if (!Schema::hasColumn($tableName, $colName)) {
            Schema::table($tableName, function (Blueprint $table) use ($colName) {
                $table->decimal($colName, 12, 2)->nullable();
            });
        }
    }

    public function down(): void
    {
        $tableName = Schema::hasTable('product_variants') ? 'product_variants' : 'varian_produk';
        $colName = Schema::hasColumn($tableName, 'price') ? 'price' : 'harga';

        if (Schema::hasColumn($tableName, $colName)) {
            Schema::table($tableName, function (Blueprint $table) use ($colName) {
                $table->dropColumn($colName);
            });
        }
    }
};