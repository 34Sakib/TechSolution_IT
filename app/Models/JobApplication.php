<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_listing_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'linkedin',
        'current_role',
        'experience',
        'skills',
        'portfolio',
        'resume_path',
        'cover_letter_path',
        'additional_info',
        'status',
        'notes'
    ];

    protected $casts = [
        'skills' => 'array'
    ];

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}
