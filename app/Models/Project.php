<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_name',
        'client',
        'status',
        'progress',
        'due_date',
        'budget',
        'description'
    ];

    protected $dates = [
        'due_date',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'due_date' => 'date:Y-m-d',
        'progress' => 'integer',
        'budget' => 'decimal:2'
    ];

    /**
     * The users that belong to the project.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Get the status color for the project.
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        return [
            'not_started' => 'secondary',
            'in_progress' => 'primary',
            'on_hold' => 'warning',
            'completed' => 'success'
        ][$this->status] ?? 'secondary';
    }

    /**
     * Get the formatted budget.
     *
     * @return string
     */
    public function getFormattedBudgetAttribute()
    {
        return '$' . number_format($this->budget, 2);
    }
}
