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
        Schema::create('pembayarans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('akomodasi_id')->constrained()->onDelete('cascade');
    $table->string('nama');
    $table->string('email');
    $table->string('telepon');
    $table->integer('jumlah_hari')->nullable(); // untuk kendaraan
    $table->integer('jumlah_malam')->nullable(); // untuk penginapan
    $table->integer('total');
    $table->string('status')->default('pending');
    $table->string('snap_token')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
