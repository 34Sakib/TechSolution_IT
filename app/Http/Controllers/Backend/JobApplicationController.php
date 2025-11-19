<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:job_application_management_access|job_application_edit|job_application_show|job_application_delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:job_application_edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:job_application_delete', ['only' => ['destroy']]);
        $this->middleware('permission:job_application_download', ['only' => ['downloadResume', 'downloadCoverLetter']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = JobApplication::with('jobListing')
                ->when($request->status, function ($q) use ($request) {
                    $q->where('status', $request->status);
                })
                ->latest();

            return DataTables::of($query)
                ->addColumn('action', function ($application) {
                    $actions = '<div class="btn-group">';
                    $actions .= '<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">Actions</button>';
                    $actions .= '<div class="dropdown-menu">';
                    $actions .= '<a class="dropdown-item view-application" href="#" data-id="' . $application->id . '"><i class="fas fa-eye me-2"></i>View</a>';
                    $actions .= '<a class="dropdown-item update-status" href="#" data-id="' . $application->id . '" data-status="' . $application->status . '"><i class="fas fa-edit me-2"></i>Update Status</a>';

                    if ($application->resume_path) {
                        $actions .= '<a class="dropdown-item" href="' . route('admin.job-applications.downloadResume', $application->id) . '"><i class="fas fa-file-pdf me-2"></i>Download Resume</a>';
                    }

                    if ($application->cover_letter_path) {
                        $actions .= '<a class="dropdown-item" href="' . route('admin.job-applications.downloadCoverLetter', $application->id) . '"><i class="fas fa-file-alt me-2"></i>Download Cover Letter</a>';
                    }

                    $actions .= '<button type="button" class="dropdown-item text-danger delete-application"';
                    $actions .= ' data-id="' . $application->id . '"';
                    $actions .= ' data-url="' . route('admin.job-applications.destroy', $application->id) . '">';
                    $actions .= '<i class="fas fa-trash me-2"></i>Delete';
                    $actions .= '</button>';


                    return $actions;
                })
                ->addColumn('job_title', function ($application) {
                    return $application->jobListing->title ?? 'N/A';
                })
                ->addColumn('applicant', function ($application) {
                    return $application->first_name . ' ' . $application->last_name;
                })
                ->editColumn('created_at', function ($application) {
                    return $application->created_at->format('M d, Y');
                })
                ->editColumn('status', function ($application) {
                    return '<span class="badge bg-' . $this->getStatusColor($application->status) . '">' . ucfirst($application->status) . '</span>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('backend.job_applications.index');
    }

    public function show(JobApplication $application)
    {
        $application->load('jobListing');

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($application);
        }

        return view('backend.job_applications.show', compact('application'));
    }

    public function edit(JobApplication $application)
    {
        return view('backend.job_applications.edit', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,interviewed,hired,rejected',
            'notes' => 'nullable|string'
        ]);

        $application->update($validated);

        return redirect()->route('admin.job-applications.index')
            ->with('success', 'Application updated successfully');
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,reviewed,interviewed,hired,rejected',
                'notes' => 'nullable|string',
            ]);

            $application->update([
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? $application->notes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'data' => [
                    'status' => $application->status,
                    'status_badge' => '<span class="badge bg-' . $this->getStatusColor($application->status) . '">' .
                        ucfirst($application->status) .
                        '</span>'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating application status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(JobApplication $application)
    {
        try {
            // Delete files if they exist
            if ($application->resume_path && Storage::exists('public/' . $application->resume_path)) {
                Storage::delete('public/' . $application->resume_path);
            }
            if ($application->cover_letter_path && Storage::exists('public/' . $application->cover_letter_path)) {
                Storage::delete('public/' . $application->cover_letter_path);
            }

            $application->delete();

            return response()->json([
                'success' => true,
                'message' => 'Application deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting application: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete application'
            ], 500);
        }
    }

    public function downloadResume(JobApplication $application)
    {
        return Storage::download('public/' . $application->resume_path);
    }

    public function downloadCoverLetter(JobApplication $application)
    {
        if (!$application->cover_letter_path) {
            abort(404);
        }
        return Storage::download('public/' . $application->cover_letter_path);
    }

    protected function getStatusColor($status)
    {
        $colors = [
            'pending' => 'warning',
            'reviewed' => 'info',
            'interviewed' => 'primary',
            'hired' => 'success',
            'rejected' => 'danger'
        ];

        return $colors[$status] ?? 'secondary';
    }
}
