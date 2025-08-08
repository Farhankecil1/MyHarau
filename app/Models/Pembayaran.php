<?php

// app/Models/Pembayaran.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'akomodasi_id', 'nama', 'email', 'telepon', 'jumlah_hari',
        'jumlah_malam', 'total', 'status', 'snap_token'
    ];

    public function akomodasi()
    {
        return $this->belongsTo(Akomodasi::class);
    }

    
}

