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
    Schema::create('detail_transaksis', function (Blueprint $table) {
        $table->id(); // ID unik untuk setiap baris detail (Auto Increment)
        $table->string('id_transaksi'); // Menghubungkan ke kolom 'no_invoice' di tabel transaksis (String INV-...)
        $table->unsignedBigInteger('id_produk'); // Menghubungkan ke ID produk di tabel produks
        $table->integer('jumlah_beli'); // Jumlah item yang dibeli
        $table->integer('subtotal'); // Total harga per item (harga * jumlah_beli)
        $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
