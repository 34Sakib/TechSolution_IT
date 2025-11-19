<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobListing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'job_type',
        'location',
        'department',
        'salary_range',
        'requirements',
        'responsibilities',
        'benefits',
        'application_deadline',
        'is_remote',
        'is_active',
        'views'
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'is_remote' => 'boolean',
        'is_active' => 'boolean',
        'views' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            $job->slug = \Str::slug($job->title);
        });

        static::updating(function ($job) {
            $job->slug = \Str::slug($job->title);
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    protected $appends = ['applications_count'];

    public function getApplicationsCountAttribute()
    {
        return $this->applications()->count();
    }
}
