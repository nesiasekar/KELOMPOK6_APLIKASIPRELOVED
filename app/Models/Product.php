<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'name', 
        'category',
        'price', 
        'images', 
        'description', 
        'defect_detail', 
        'usage_duration', 
        'status',
        'type',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query) {
        return $query->where('status', 'active');
    }

    public function donationProof()
    {
        return $this->hasOne(DonationProof::class);
    }
}