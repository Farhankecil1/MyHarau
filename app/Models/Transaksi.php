<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    
    protected $fillable = [
        'order_id',
        'user_id',
        'akomodasi_id',
        'amount',
        'status',
        'payment_type',
        'transaction_time',
        'transaction_id',
        'response_data',
        'notes'
    ];

    /**
     * Get the user that owns the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the akomodasi related to this transaction.
     */
    public function akomodasi()
    {
        return $this->belongsTo(Akomodasi::class, 'akomodasi_id');
    }

    /**
     * Check if transaction is successful.
     */
    public function isSuccess()
    {
        return $this->status === 'success';
    }

    /**
     * Check if transaction is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if transaction has failed.
     */
    public function isFailed()
    {
        return $this->status === 'failed';
    }

    /**
     * Check if transaction is in challenge status.
     */
    public function isChallenge()
    {
        return $this->status === 'challenge';
    }
}