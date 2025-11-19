<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Stat;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // Get featured testimonials
        $testimonials = Testimonial::active()
            ->featured()
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
            
        // Get active stats ordered by sort_order
        $stats = Stat::active()
            ->ordered()
            ->limit(4) // We'll show 4 stats as per the current layout
            ->get();
            
        return view('frontend.portfolio.index', compact('testimonials', 'stats'));
    }
}
