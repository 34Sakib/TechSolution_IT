<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MissionVision extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'type',
        'icon',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    // Constants for type
    const TYPE_MISSION = 'mission';
    const TYPE_VISION = 'vision';

    public static function getTypeOptions()
    {
        return [
            self::TYPE_MISSION => 'Mission',
            self::TYPE_VISION => 'Vision',
        ];
    }
}
