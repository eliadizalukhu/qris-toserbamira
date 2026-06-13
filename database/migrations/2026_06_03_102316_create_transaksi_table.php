<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->string('no_invoice')->unique();
        $table->dateTime('tgl_transaksi');
        $table->integer('total_harga');
        $table->string('qris_payload_url')->nullable();
        $table->enum('status_pembayaran', ['Belum Lunas', 'Sukses']);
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
        Schema::dropIfExists('transaksi');
    }
};
