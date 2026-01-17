<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'short_description',
        'description',
        'featured_image',
        'features',
        'technologies',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active',
        'display_order'
    ];

    protected $casts = [
        'features' => 'array',
        'technologies' => 'array',
        'is_active' => 'boolean',
        'display_order' => 'integer'
    ];

    /**
     * Get the service that owns the service detail.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Scope a query to only include active service details.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
