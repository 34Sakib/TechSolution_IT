<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Stat;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // Get published portfolios ordered by featured first, then sort order
        $portfolios = Portfolio::published()
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get unique categories for filtering
        $categories = Portfolio::published()
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();
        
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
            
        return view('frontend.portfolio.index', compact('portfolios', 'categories', 'testimonials', 'stats'));
    }
    
    /**
     * Show portfolio details
     */
    public function show($id)
    {
        $portfolio = Portfolio::published()
            ->findOrFail($id);
            
        // Get related portfolios (same category, excluding current)
        $relatedPortfolios = Portfolio::published()
            ->where('category', $portfolio->category)
            ->where('id', '!=', $portfolio->id)
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order', 'asc')
            ->limit(3)
            ->get();
            
        return view('frontend.portfolio.show', compact('portfolio', 'relatedPortfolios'));
    }
}
