<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\Stat;
use App\Models\AboutHero;
use App\Models\MissionVision;
use App\Models\Value;
use App\Models\TimelineEvent;
use Illuminate\Http\Request;

class AboutusController extends Controller
{
    public function index()
    {
        // Get the active hero section
        $hero = AboutHero::where('is_active', true)
            ->orderBy('display_order')
            ->first();

        // Get active team members ordered by their position order
        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
            
        // Get active stats ordered by sort_order
        $stats = Stat::active()
            ->ordered()
            ->limit(4) // We'll show 4 stats as per the current layout
            ->get();
            
        // Get active Mission & Vision items
        $missionVision = MissionVision::where('is_active', true)
            ->orderBy('order')
            ->get();
            
        // Separate mission and vision items
        $mission = $missionVision->where('type', 'mission')->first();
        $vision = $missionVision->where('type', 'vision')->first();
        
        // Debug: Log the data for troubleshooting
        \Log::info('About Page Data:', [
            'hero' => $hero ? 'Found' : 'Not found',
            'team_members_count' => $teamMembers->count(),
            'stats_count' => $stats->count(),
            'mission_vision_count' => $missionVision->count()
        ]);
            
        // Get active Values
        $values = Value::where('is_active', true)
            ->orderBy('order')
            ->get();
            
        // Get active Timeline Events ordered by year and then by order
        $timelineEvents = TimelineEvent::where('is_active', true)
            ->orderBy('year', 'desc')
            ->orderBy('order')
            ->get();

        return view('frontend.about.index', compact(
            'teamMembers', 
            'stats', 
            'hero',
            'mission',
            'vision',
            'missionVision',
            'values',
            'timelineEvents'
        ));
    }
}
