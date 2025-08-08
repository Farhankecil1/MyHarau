<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akomodasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_akomodasi',
        'kategori', 
        'deskripsi',
        'alamat',
        'harga_per_malam',
        'fasilitas',
        'kontak_person',
        'nomor_telepon',
        'email_kontak',
        'kapasitas_tamu',
        'jumlah_kamar',
        'foto_utama',
        'foto_tambahan',
        'latitude',
        'longitude',
        'status'
    ];

    protected $casts = [
        'harga_per_malam' => 'decimal:2',
        'foto_tambahan' => 'array',
        'latitude' => 'decimal:8,6',
        'longitude' => 'decimal:9,6',
    ];

    // Relationship dengan User (penyedia)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_malam, 0, ',', '.');
    }

    // Scope untuk filter berdasarkan status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
