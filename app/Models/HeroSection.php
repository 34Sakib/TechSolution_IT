<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'button1_text',
        'button1_url',
        'button2_text',
        'button2_url',
        'image',
        'status'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
