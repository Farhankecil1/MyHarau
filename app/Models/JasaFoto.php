<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JasaFoto extends Model
{
    use HasFactory;

    protected $table = 'jasa_foto';

    protected $fillable = [
        'jasa_id',
        'nama_file',
        'path_file',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship dengan JasaPenyedia
    public function jasa()
    {
        return $this->belongsTo(JasaPenyedia::class, 'jasa_id');
    }



    // Get full path for the photo
    public function getFullPathAttribute()
    {
        return storage_path('app/public/' . $this->path_file);
    }

    // Check if file exists
    public function exists()
    {
        return Storage::disk('public')->exists($this->path_file);
    }

    // Delete file from storage
    public function deleteFile()
    {
        if ($this->exists()) {
            return Storage::disk('public')->delete($this->path_file);
        }
        return false;
    }

    // Boot method to handle file deletion when model is deleted
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($foto) {
            $foto->deleteFile();
        });
    }
}
