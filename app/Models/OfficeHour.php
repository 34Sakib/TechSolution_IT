<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeHour extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'day',
        'opening_time',
        'closing_time',
        'is_closed',
        'time_zone',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_closed' => 'boolean',
        'order' => 'integer',
        'opening_time' => 'string',  // safer for TIME column
        'closing_time' => 'string'
    ];

    public const DAYS = [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("FIELD(day, 'monday','tuesday','wednesday','thursday','friday','saturday','sunday')")
                     ->orderBy('opening_time');
    }

    // Formatted hours
    public function getFormattedHoursAttribute()
    {
        if ($this->is_closed) {
            return 'Closed';
        }

        if (empty($this->opening_time) || empty($this->closing_time)) {
            return '—';
        }

        try {
            $opening = \Carbon\Carbon::parse($this->opening_time)->format('g:i A');
            $closing = \Carbon\Carbon::parse($this->closing_time)->format('g:i A');
            return $opening . ' - ' . $closing;
        } catch (\Exception $e) {
            \Log::error('Error formatting office hours: ' . $e->getMessage());
            return '—';
        }
    }
}
