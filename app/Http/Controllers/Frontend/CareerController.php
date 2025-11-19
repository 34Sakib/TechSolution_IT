<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Benefit;
use App\Models\Culture;
use App\Models\JobListing;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CareerController extends Controller
{
    public function index()
    {
        $benefits = Benefit::where('is_active', true)
            ->orderBy('order')
            ->get();
            
        $cultures = Culture::where('is_active', true)
            ->orderBy('order')
            ->get();
            
        $jobListings = JobListing::where('is_active', true)
            ->where('application_deadline', '>=', now())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('frontend.career.index', compact('benefits', 'cultures', 'jobListings'));
    }

    public function show($slug)
    {
        $job = JobListing::where('slug', $slug)
            ->where('is_active', true)
            ->where('application_deadline', '>=', now())
            ->firstOrFail();

        // Increment views count
        $job->increment('views');

        // Format requirements and responsibilities as arrays
        $job->requirements_list = array_filter(preg_split("/\r\n|\r|\n/", $job->requirements));
        $job->responsibilities_list = $job->responsibilities ? array_filter(preg_split("/\r\n|\r|\n/", $job->responsibilities)) : [];
        $job->benefits_list = $job->benefits ? array_filter(preg_split("/\r\n|\r|\n/", $job->benefits)) : [];

        // Get related jobs (same department)
        $relatedJobs = JobListing::where('department', $job->department)
            ->where('id', '!=', $job->id)
            ->where('is_active', true)
            ->where('application_deadline', '>=', now())
            ->take(3)
            ->get();

        // Format job type for display
        $job->type_display = ucfirst(str_replace('-', ' ', $job->job_type));
        if ($job->is_remote) {
            $job->type_display .= ' / Remote';
        }

        return view('frontend.career.details', compact('job', 'relatedJobs'));
    }

    /**
     * Show the job application form
     */
    public function apply($jobId)
    {
        $job = JobListing::where('id', $jobId)
            ->where('is_active', true)
            ->where('application_deadline', '>=', now())
            ->firstOrFail();
            
        return view('frontend.career.apply', compact('job'));
    }

    /**
     * Store a new job application
     */
    public function storeApplication(Request $request)
    {
        $validated = $request->validate([
            'job_listing_id' => 'required|exists:job_listings,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'linkedin' => 'nullable|url|max:255',
            'portfolio' => 'nullable|url|max:255',
            'current_role' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'skills' => 'required|array|min:1',
            'skills.*' => 'string|max:255',
            'additional_info' => 'nullable|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Handle file uploads
        $resumePath = $this->uploadFile($request->file('resume'), 'resumes');
        $coverLetterPath = $request->hasFile('cover_letter') 
            ? $this->uploadFile($request->file('cover_letter'), 'cover_letters')
            : null;

        // Create application
        $application = JobApplication::create([
            'job_listing_id' => $validated['job_listing_id'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'linkedin' => $validated['linkedin'] ?? null,
            'portfolio' => $validated['portfolio'] ?? null,
            'current_role' => $validated['current_role'],
            'experience' => $validated['experience'],
            'skills' => $validated['skills'],
            'additional_info' => $validated['additional_info'] ?? null,
            'resume_path' => $resumePath,
            'cover_letter_path' => $coverLetterPath,
            'status' => 'pending',
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your application has been submitted successfully!',
                'email' => $validated['email']
            ]);
        }
        
        return redirect()->back()
            ->with([
                'success' => 'Your application has been submitted successfully!',
                'email' => $validated['email']
            ]);
    }

    /**
     * Handle file upload
     */
    private function uploadFile($file, $folder)
    {
        $fileName = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folder, $fileName, 'public');
    }
}
