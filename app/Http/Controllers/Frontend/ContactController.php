<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\ContactInformation;
use App\Models\OfficeHour;
use App\Models\ContactForm;
use App\Models\MapSection;
use App\Models\FooterSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        // Get active and ordered FAQs
        $faqs = FAQ::active()->ordered()->get();
        
        // Get active contact information ordered by their specified order
        $contactInfo = ContactInformation::active()
            ->ordered()
            ->get()
            ->groupBy('type');
            
        // Get active office hours ordered by their specified order
        $officeHours = OfficeHour::active()
            ->ordered()
            ->get();
        
        // Get active map sections ordered by their specified order
        $mapSections = MapSection::active()
            ->orderBy('sort_order', 'asc')
            ->get();
        
        // Get footer settings for social media links
        $footerSettings = FooterSetting::getSettings();
        
        // Debug: Log map sections data
        \Log::info('Map sections count: ' . $mapSections->count());
        \Log::info('Map sections data:', $mapSections->toArray());
        
        return view('frontend.contact.index', compact('faqs', 'contactInfo', 'officeHours', 'mapSections', 'footerSettings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'newsletter' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $contactForm = ContactForm::create($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.',
                'data' => $contactForm
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'There was an error submitting your message. Please try again.'
            ], 500);
        }
    }
}
