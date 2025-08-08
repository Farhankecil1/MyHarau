<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bengkel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
        'latitude',
        'longitude',
        'rating',
        'specialization',
        'opening_hours',
        'image',
        'description',
        'services',
        'website'
    ];
    
    public function reviews()
    {
        return $this->hasMany(BengkelReview::class);
    }
    
    // Mendapatkan rata-rata rating dari reviews
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: $this->rating;
    }
    
    // Menghitung jumlah review
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }
}