<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class AboutusController extends Controller
{
    public function index()
    {
        // Get active team members ordered by their position order
        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
            
        // Debug: Log the team members data
        \Log::info('Team Members Data:', ['count' => $teamMembers->count(), 'data' => $teamMembers->toArray()]);
            
        return view('frontend.about.index', compact('teamMembers'));
    }
}
