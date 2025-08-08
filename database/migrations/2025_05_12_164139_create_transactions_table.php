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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->unsignedBigInteger('akomodasi_id');
            $table->string('nama_pemesan');
            $table->string('email');
            $table->string('phone');
            $table->decimal('gross_amount', 15, 2);
            $table->enum('status', ['pending', 'success', 'failed', 'expired', 'denied', 'challenge', 'cancelled'])
                  ->default('pending');
            $table->text('transaction_data')->nullable();
            $table->string('snap_token')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_code')->nullable();
            $table->timestamp('transaction_time')->nullable();
            $table->timestamp('settlement_time')->nullable();
            $table->timestamps();

            $table->foreign('akomodasi_id')->references('id')->on('akomodasis')->onDelete('cascade');
            $table->index(['order_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};