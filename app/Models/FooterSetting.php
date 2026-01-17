<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'logo',
        'description',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'youtube_url',
        'address',
        'phone',
        'email'
    ];

    /**
     * Get the current footer settings
     *
     * @return \App\Models\FooterSetting
     */
    public static function getSettings()
    {
        return static::firstOrCreate([], [
            'company_name' => 'TechSolutions',
            'logo' => null,
            'description' => 'We provide innovative IT solutions to help businesses thrive in the digital era. Our team of experts is dedicated to delivering exceptional results.',
            'facebook_url' => '#',
            'twitter_url' => '#',
            'linkedin_url' => '#',
            'instagram_url' => '#',
            'address' => 'Dhaka, Bangladesh',
            'phone' => '01111111111',
            'email' => 'info@techsolutions.com'
        ]);
    }
}
