<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akomodasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama', 
        'tipe', 
        'deskripsi',
        'foto', 
        'alamat', 
        'telepon',
        'jenis_penginapan', 
        'jenis_kendaraan', 
        'kapasitas',
        'fasilitas', 
        'harga', 
        'kamar_tersedia', 
        'unit_tersedia',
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
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Method untuk cek ketersediaan
    public function isTersedia()
    {
        return $this->status === 'approved';
    }

    // Get foto array
    public function getFotoArrayAttribute()
    {
        return json_decode($this->foto, true) ?? [];
    }

    // Get first photo
    public function getFirstPhotoAttribute()
    {
        $photos = $this->foto_array;
        return !empty($photos) ? asset('storage/' . $photos[0]) : asset('images/no-image.jpg');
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
