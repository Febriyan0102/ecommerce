<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->bigInteger('cart_id')->unsigned();
        $table->bigInteger('user_id')->unsigned(); // Tambahkan ini
        $table->bigInteger('alamat_pengiriman_id')->unsigned(); // Tambahkan ini
        $table->string('no_invoice'); // Tambahkan ini
        $table->string('status'); // Tambahkan ini (pending/success/dll)
        
        // Data alamat (untuk arsip jika alamat utama diubah user nantinya)
        $table->string('nama_penerima');
        $table->string('no_tlp');
        $table->text('alamat');
        $table->string('provinsi');
        $table->string('kota');
        $table->string('kecamatan');
        $table->string('kelurahan');
        $table->string('kodepos');
        
        // Foreign Key
        $table->foreign('cart_id')->references('id')->on('carts');
        $table->foreign('user_id')->references('id')->on('users');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}