<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaPenyedia extends Model
{
    use HasFactory;

    protected $table = 'jasa_penyedia';

    protected $fillable = [
        'user_id',
        'nama_jasa',
        'kategori',
        'deskripsi',
        'harga',
        'alamat',
        'telepon',
        'email',
        'fasilitas',
        'syarat_ketentuan',
        'status_verifikasi',
        'keterangan_admin',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship dengan User (penyedia jasa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan JasaFoto (multiple photos)
    public function fotos()
    {
        return $this->hasMany(JasaFoto::class, 'jasa_id');
    }

    // Get primary photo
    public function primaryFoto()
    {
        return $this->hasOne(JasaFoto::class, 'jasa_id')->where('is_primary', true);
    }

    // Scope untuk filter berdasarkan status verifikasi
    public function scopePending($query)
    {
        return $query->where('status_verifikasi', 'pending');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_verifikasi', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status_verifikasi', 'ditolak');
    }

    // Get formatted price
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Get status badge class
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status_verifikasi) {
            case 'pending':
                return 'bg-warning';
            case 'disetujui':
                return 'bg-success';
            case 'ditolak':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    // Get status text
    public function getStatusTextAttribute()
    {
        switch ($this->status_verifikasi) {
            case 'pending':
                return 'Menunggu Verifikasi';
            case 'disetujui':
                return 'Disetujui';
            case 'ditolak':
                return 'Ditolak';
            default:
                return 'Unknown';
        }
    }
}
