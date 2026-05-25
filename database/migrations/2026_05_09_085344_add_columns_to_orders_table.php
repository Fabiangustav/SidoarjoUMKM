<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nama_pembeli');
        $table->string('no_hp');
        $table->text('alamat');
        $table->string('kecamatan');
        $table->string('catatan')->nullable();
        $table->string('metode_pembayaran')->default('cod');
        $table->string('status')->default('pending');
        $table->integer('total_harga');
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['user_id','nama_pembeli','no_hp','alamat','kecamatan','catatan','metode_pembayaran','status','total_harga']);
    });
}
}