<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BengkelReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'bengkel_id',
        'user_id',
        'rating',
        'comment'
    ];

    public function bengkel()
    {
        return $this->belongsTo(Bengkel::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}