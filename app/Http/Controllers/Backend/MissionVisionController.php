<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MissionVision;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class MissionVisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('mission_vision_view');
        
        if ($request->ajax()) {
            $data = MissionVision::select('*');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('type_formatted', function($row) {
                    return ucfirst($row->type);
                })
                ->addColumn('status', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) {
                    $btn = '<div class="action-btns">';
                    
                    // View button - always visible if you have view permission
                    $btn .= '<button type="button" class="btn btn-sm btn-view view-btn" data-id="'.$row->id.'" title="View"><i class="fas fa-eye"></i></button> ';
                    
                    // Edit button - only if user has edit permission
                    if (auth()->user()->can('mission_vision_edit')) {
                        $btn .= '<button type="button" class="btn btn-sm btn-edit edit-btn" data-id="'.$row->id.'" title="Edit"><i class="fas fa-edit"></i></button> ';
                    }
                    
                    // Delete button - only if user has delete permission
                    if (auth()->user()->can('mission_vision_delete')) {
                        $btn .= '<button type="button" class="btn btn-sm btn-delete delete-btn" data-id="'.$row->id.'" title="Delete"><i class="fas fa-trash"></i></button>';
                    }
                    
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('backend.mission-vision.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('mission_vision_create');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:mission,vision',
            'icon' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data = $request->except('_token');
        
        // No need to handle file upload, just store the icon class
        MissionVision::create($data);

        return response()->json(['success' => 'Mission/Vision created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $this->authorize('mission_vision_view');
        $item = MissionVision::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $this->authorize('mission_vision_edit');
        $item = MissionVision::findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorize('mission_vision_edit');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:mission,vision',
            'icon' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $item = MissionVision::findOrFail($id);
        $data = $request->except('_token', '_method');
        
        // No need to handle file upload, just update the icon class

        $item->update($data);

        return response()->json(['success' => 'Mission/Vision updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->authorize('mission_vision_delete');
        
        $item = MissionVision::findOrFail($id);
        $item->delete();
        
        return response()->json(['success' => 'Mission/Vision deleted successfully.']);
    }
    
    /**
     * Get all mission/vision items for the frontend
     */
    public function getMissionVision()
    {
        $mission = MissionVision::where('type', 'mission')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
            
        $vision = MissionVision::where('type', 'vision')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
            
        return response()->json([
            'mission' => $mission,
            'vision' => $vision
        ]);
    }
}
