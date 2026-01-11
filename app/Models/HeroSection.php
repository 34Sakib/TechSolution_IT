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
        'video',
        'status',
        'video_thumbnail'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getVideoUrlAttribute()
    {
        return $this->video ? asset($this->video) : null;
    }

    public function getVideoThumbnailUrlAttribute()
    {
        return $this->video_thumbnail ? asset($this->video_thumbnail) : null;
    }
}
