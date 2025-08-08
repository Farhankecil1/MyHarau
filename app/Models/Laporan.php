<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;
    
    /**
     * Nama tabel yang digunakan model ini
     *
     * @var string
     */
    protected $table = 'laporan';
    
    /**
     * Atribut yang dapat diisi secara massal
     *
     * @var array
     */
    protected $fillable = [
        'kode_laporan',
        'tujuan',
        'judul',
        'nama_pelapor',
        'email',          // Field email ditambahkan
        'no_hp',
        'alamat',
        'kategori',
        'tanggal_kejadian',
        'lokasi_kejadian',
        'deskripsi',
        'foto',
        'tingkat_urgency',
        'status',
        'keterangan_status',
        'ditangani_oleh',
        'catatan',
    ];
    
    /**
     * Atribut yang harus dikonversi ke tipe data tertentu
     *
     * @var array
     */
    protected $casts = [
        'tanggal_kejadian' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Mendapatkan URL foto jika ada
     *
     * @return string|null
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        
        return null;
    }
    
    /**
     * Mendapatkan nama tujuan laporan yang lebih deskriptif
     *
     * @return string
     */
    public function getTujuanNamaAttribute()
    {
        $tujuanMap = [
            'pengelola' => 'Pengelola Kampung Eropa Harau',
            'polsek' => 'Polsek',
            'puskesmas' => 'Puskesmas',
            'pemadam' => 'Pemadam Kebakaran',
        ];
        
        return $tujuanMap[$this->tujuan] ?? $this->tujuan;
    }
    
    /**
     * Mendapatkan warna berdasarkan status laporan
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        $colorMap = [
            'Menunggu' => 'warning',
            'Diproses' => 'info',
            'Selesai' => 'success',
            'Ditolak' => 'danger',
        ];
        
        return $colorMap[$this->status] ?? 'secondary';
    }
    
    /**
     * Mendapatkan warna berdasarkan tingkat urgency
     *
     * @return string
     */
    public function getUrgencyColorAttribute()
    {
        $colorMap = [
            'Rendah' => 'success',
            'Sedang' => 'info',
            'Tinggi' => 'warning',
            'Darurat' => 'danger',
        ];
        
        return $colorMap[$this->tingkat_urgency] ?? 'secondary';
    }
    
    /**
     * Validasi format email
     *
     * @return bool
     */
    public function isValidEmail()
    {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Mendapatkan informasi kontak pelapor yang lengkap
     *
     * @return array
     */
    public function getKontakPelaporAttribute()
    {
        return [
            'nama' => $this->nama_pelapor,
            'email' => $this->email,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
        ];
    }
}