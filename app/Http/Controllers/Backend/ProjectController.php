<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $projects = Project::with('users')->latest();

            return DataTables::of($projects)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    $color = match($row->status) {
                        'not_started' => 'secondary',
                        'in_progress' => 'primary',
                        'on_hold' => 'warning',
                        'completed' => 'success',
                        default => 'secondary',
                    };
                    return '<span class="badge bg-' . $color . '">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';
                })
                ->addColumn('progress', function($row) {
                    // Define colors based on progress percentage
                    if ($row->progress >= 100) {
                        $color = 'success';
                        $textColor = 'text-white';
                    } elseif ($row->progress >= 70) {
                        $color = 'info';
                        $textColor = 'text-white';
                    } elseif ($row->progress >= 40) {
                        $color = 'primary';
                        $textColor = 'text-white';
                    } elseif ($row->progress >= 20) {
                        $color = 'warning';
                        $textColor = 'text-dark';
                    } else {
                        $color = 'danger';
                        $textColor = 'text-white';
                    }
                    
                    return sprintf(
                        '<div class="progress" style="height: 24px; border-radius: 12px; overflow: visible;">
                            <div class="progress-bar bg-%s %s d-flex align-items-center justify-content-center" 
                                 role="progressbar" 
                                 style="width:%d%%; border-radius: 12px;"
                                 aria-valuenow="%d" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                %d%%
                            </div>
                        </div>',
                        $color,
                        $textColor,
                        $row->progress,
                        $row->progress,
                        $row->progress
                    );
                })
                ->addColumn('budget', function($row) {
                    return '$' . number_format($row->budget, 2);
                })
                ->addColumn('action', function($row) {
                    $viewBtn = '<button class="btn btn-sm btn-info me-1" data-bs-toggle="modal" data-bs-target="#viewProjectModal' . $row->id . '"><i class="fas fa-eye"></i></button>';
                    $editBtn = auth()->user()->can('project-edit') 
                        ? '<button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editProjectModal' . $row->id . '"><i class="fas fa-edit"></i></button>'
                        : '';
                    $deleteBtn = auth()->user()->can('project-delete') 
                        ? '<button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteProjectModal' . $row->id . '"><i class="fas fa-trash"></i></button>'
                        : '';
                    return $viewBtn . $editBtn . $deleteBtn;
                })
                ->rawColumns(['status', 'progress', 'action'])
                ->make(true);
        }

        $teamMembers = User::role(['admin', 'super admin', 'manager', 'user'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $projects = Project::with('users')->latest()->get();

        return view('backend.projects.index', compact('projects', 'teamMembers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'project_name' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:not_started,in_progress,on_hold,completed',
            'progress' => 'required|integer|min:0|max:100',
            'due_date' => 'required|date|after_or_equal:today',
            'budget' => 'required|numeric|min:0',
            'team_members' => 'required|array|min:1',
            'team_members.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            
            $project = Project::create([
                'project_name' => $request->project_name,
                'client' => $request->client,
                'description' => $request->description,
                'status' => $request->status,
                'progress' => $request->progress,
                'due_date' => $request->due_date,
                'budget' => $request->budget,
            ]);
            
            $project->users()->sync($request->team_members);
            
            DB::commit();
            
            return redirect()
                ->route('admin.projects.index')
                ->with('success', 'Project created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating project: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->with('error', 'Error creating project. Please try again.')
                ->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validator = Validator::make($request->all(), [
            'project_name' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:not_started,in_progress,on_hold,completed',
            'progress' => 'required|integer|min:0|max:100',
            'due_date' => 'required|date',
            'budget' => 'required|numeric|min:0',
            'team_members' => 'required|array|min:1',
            'team_members.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::transaction(function() use ($request, $project) {
            $project->update([
                'project_name' => $request->project_name,
                'client' => $request->client,
                'description' => $request->description,
                'status' => $request->status,
                'progress' => $request->progress,
                'due_date' => $request->due_date,
                'budget' => $request->budget,
            ]);
            $project->users()->sync($request->team_members);
        });

        return redirect()->route('admin.projects.index')->with('success','Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        try {
            $project->delete();
            
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Project deleted successfully']);
            }
            
            return redirect()->route('admin.projects.index')
                ->with('success', 'Project deleted successfully');
                
        } catch (\Exception $e) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Error deleting project: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Error deleting project: ' . $e->getMessage());
        }
    }
}
