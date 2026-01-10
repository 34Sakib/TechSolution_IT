<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'client',
        'project_url',
        'status',
        'sort_order',
        'is_featured',
        'technologies',
        'completion_date'
    ];

    protected $dates = [
        'completion_date',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'completion_date' => 'date:Y-m-d',
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'technologies' => 'array'
    ];

    /**
     * Get the status color for the portfolio.
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        return [
            'draft' => 'secondary',
            'published' => 'success',
            'archived' => 'warning'
        ][$this->status] ?? 'secondary';
    }

    /**
     * Get the formatted technologies as array.
     *
     * @return array
     */
    public function getTechnologiesArrayAttribute()
    {
        if (is_string($this->technologies)) {
            return array_map('trim', explode(',', $this->technologies));
        }
        
        return $this->technologies ?? [];
    }

    /**
     * Set the technologies as comma-separated string.
     *
     * @param mixed $value
     * @return void
     */
    public function setTechnologiesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['technologies'] = implode(', ', $value);
        } else {
            $this->attributes['technologies'] = $value;
        }
    }

    /**
     * Scope to get only published portfolios.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope to get only featured portfolios.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to order by sort order.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }
}
