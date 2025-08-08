<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $latestTransactions = ModelPayment::where('payment_status', 'berhasil')
        ->join('users', 'tb_payment.user_id', '=', 'users.id')
        ->join('tb_produk', 'tb_payment.productId', '=', 'tb_produk.id')
        ->join('users as seller', 'tb_produk.user_id', '=', 'seller.id')
        ->select(
            'tb_payment.*',
            'users.name as buyer_name',
            'seller.name as seller_name',
            'seller.shop_name',
            'tb_produk.name as product_name'
        )
        ->orderBy('tb_payment.created_at', 'desc')
        ->take(5)
        ->get();
    
    }

    public function down()
    {
        Schema::dropIfExists('tb_payment');
    }
};
