<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderOptionsToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('kategori')->nullable()->after('name'); // makanan/minuman
        $table->boolean('has_level')->default(false)->after('kategori'); // ada opsi level pedas?
        $table->string('ukuran_options')->nullable()->after('has_level'); // opsi ukuran minuman (JSON)
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['kategori', 'has_level', 'ukuran_options']);
    });
}
}