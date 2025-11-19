<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Process;
use App\Models\FAQ;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['activeServiceDetails' => function($query) {
                $query->orderBy('display_order');
            }])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();
            
        $processes = Process::where('status', true)
            ->orderBy('step_number')
            ->get();
            
        $faqs = FAQ::where('status', true)
            ->orderBy('display_order')
            ->get();
            
        // Get active pricing plans, ordered by sort_order
        $pricingPlans = PricingPlan::active()
            ->ordered()
            ->get();
            
        return view('frontend.services.index', compact('services', 'processes', 'faqs', 'pricingPlans'));
    }

    /**
     * Display the specified service.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        $service = Service::with(['serviceDetails' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('display_order');
            }])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
            
        $serviceDetail = $service->serviceDetails->first();
        
        $relatedServices = Service::where('is_active', true)
            ->where('id', '!=', $service->id)
            ->with(['serviceDetails' => function($query) {
                $query->where('is_active', true);
            }])
            ->inRandomOrder()
            ->limit(3)
            ->get();
            
        return view('frontend.services.details', compact('service', 'serviceDetail', 'relatedServices'));
    }
}
