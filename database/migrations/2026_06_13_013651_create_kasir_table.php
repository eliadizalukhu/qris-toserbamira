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
    public function up(): void
    {
    Schema::create('kasir', function (Blueprint $table) {
        $table->id();
        // Menghubungkan id kasir ke id di tabel users (Foreign Key)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('no_hp')->nullable();
        $table->text('alamat')->nullable();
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
        Schema::dropIfExists('kasir');
    }
};
