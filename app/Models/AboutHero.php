<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class AboutHero extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'about_hero';

    protected $fillable = [
        'title',
        'description',
        'content',
        'button_text',
        'button_link',
        'image',
        'background_image',
        'video_link',
        'is_active',
        'display_order'
    ];

    protected $appends = ['image_url', 'background_image_url'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active heroes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order by display order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }

    /**
     * Get the full URL for the image.
     */
    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    /**
     * Get the full URL for the background image.
     */
    public function getBackgroundImageUrlAttribute()
    {
        return $this->background_image ? Storage::url($this->background_image) : null;
    }
}
