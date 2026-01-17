<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TimelineEvent;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TimelineEventController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = TimelineEvent::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) {
                    $btn = '<div class="d-flex gap-1">';
                    $btn .= '<button class="btn btn-sm btn-info view-btn" data-id="'.$row->id.'" title="View"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button class="btn btn-sm btn-primary edit-btn" data-id="'.$row->id.'" title="Edit"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'" title="Delete"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.timeline-events.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|string|max:10',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);
        TimelineEvent::create($request->all());
        return response()->json(['success' => 'Timeline event created successfully.']);
    }

    public function show($id)
    {
        $event = TimelineEvent::findOrFail($id);
        return response()->json($event);
    }

    public function edit($id)
    {
        $event = TimelineEvent::findOrFail($id);
        return response()->json($event);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'year' => 'required|string|max:10',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);
        
        $event = TimelineEvent::findOrFail($id);
        $event->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Timeline event updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $event = TimelineEvent::findOrFail($id);
        $event->delete();
        return response()->json(['success' => true, 'message' => 'Timeline event deleted successfully.'], 200);
    }
}
