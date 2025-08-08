<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AkomodasiSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'tipe',
        'deskripsi',
        'alamat',
        'harga',
        'kapasitas',
        'telepon',
        'fasilitas',
        'foto',
        'status',
        'jenis_penginapan',
        'kamar_tersedia',
        'jenis_kendaraan',
        'unit_tersedia',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'harga' => 'decimal:2'
    ];

    // Relationship dengan User (penyedia jasa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan User (admin yang review)
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
