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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            
            // Using unsignedBigInteger and explicit foreign key definition for flexibility
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Same for akomodasi - allowing for more control over the constraint
            $table->unsignedBigInteger('akomodasi_id');
            // We'll comment this out initially and add instructions to add it later if needed
            // $table->foreign('akomodasi_id')->references('id')->on('akomodasi')->onDelete('cascade');
            
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('pending'); // pending, success, failed, challenge
            $table->string('payment_type')->nullable();
            $table->datetime('transaction_time')->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('response_data')->nullable(); // JSON response from payment gateway
            $table->text('notes')->nullable(); // For errors or additional information
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};