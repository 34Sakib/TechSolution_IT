<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class JobListingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:job_listing_management_access', ['only' => ['index']]);
        $this->middleware('permission:job_listing_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:job_listing_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:job_listing_delete', ['only' => ['destroy']]);
        $this->middleware('permission:job_listing_show', ['only' => ['show']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = JobListing::select('*');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row) {
                    $viewBtn = '<button type="button" data-id="'.$row->id.'" class="viewBtn btn btn-info btn-sm"><i class="fas fa-eye"></i></button>';
                    $editBtn = '<button type="button" data-id="'.$row->id.'" class="editBtn btn btn-primary btn-sm ms-1"><i class="fas fa-edit"></i></button>';
                    $deleteBtn = '<button type="button" data-id="'.$row->id.'" class="deleteBtn btn btn-danger btn-sm ms-1"><i class="fas fa-trash"></i></button>';
                    return '<div class="d-flex">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                })
                ->editColumn('is_active', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->editColumn('created_at', function($row) {
                    return $row->created_at->format('d M Y');
                })
                ->rawColumns(['action', 'is_active'])
                ->make(true);
        }

        return view('backend.job-listings.index');
    }

    public function create()
    {
        return view('backend.job-listings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'job_type' => 'required|in:full-time,part-time,contract,internship,temporary',
            'location' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'requirements' => 'required|string',
            'responsibilities' => 'nullable|string',
            'benefits' => 'nullable|string',
            'application_deadline' => 'required|date|after:today',
            'is_remote' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_remote'] = $request->has('is_remote');
        $validated['is_active'] = $request->has('is_active');

        JobListing::create($validated);

        return response()->json(['success' => 'Job listing created successfully.']);
    }

    public function show($job_listing)
    {
        $jobListing = JobListing::findOrFail($job_listing);
        return response()->json($jobListing);
    }

    public function edit($job_listing)
    {
        $jobListing = JobListing::findOrFail($job_listing);
        return response()->json($jobListing);
    }

    public function update(Request $request, $job_listing)
    {
        $jobListing = JobListing::findOrFail($job_listing);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'job_type' => 'required|in:full-time,part-time,contract,internship,temporary',
            'location' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'requirements' => 'required|string',
            'responsibilities' => 'nullable|string',
            'benefits' => 'nullable|string',
            'application_deadline' => 'required|date|after:today',
            'is_remote' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_remote'] = $request->has('is_remote');
        $validated['is_active'] = $request->has('is_active');

        $jobListing->update($validated);

        return response()->json(['success' => 'Job listing updated successfully.']);
    }

    public function destroy($job_listing)
    {
        $jobListing = JobListing::findOrFail($job_listing);
        $jobListing->delete();
        return response()->json(['success' => 'Job listing deleted successfully.']);
    }
}
