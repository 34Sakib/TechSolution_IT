<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StatController extends Controller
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
            $stats = Stat::latest();

            return DataTables::of($stats)
                ->addIndexColumn()
                ->addColumn('icon_display', function($stat) {
                    return $stat->icon ? '<i class="'.$stat->icon.' fa-lg text-primary"></i>' : '-';
                })
                ->addColumn('is_active', function($stat) {
                    return $stat->is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('action', function($stat) {
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button class="btn btn-sm btn-info view-stat" data-id="'.$stat->id.'" title="View"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button class="btn btn-sm btn-warning edit-stat ms-1" data-id="'.$stat->id.'" title="Edit"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button class="btn btn-sm btn-danger delete-stat ms-1" data-id="'.$stat->id.'" title="Delete"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['icon_display', 'is_active', 'action'])
                ->make(true);
        }

        return view('backend.stats.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:stats,title',
            'icon' => 'nullable|string|max:255',
            'count' => 'required|integer|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $stat = Stat::create($validated);

        return response()->json(['success' => true, 'message' => 'Stat added successfully', 'data' => $stat]);
    }

    public function show($id)
    {
        $stat = Stat::find($id);

        if (!$stat) {
            return response()->json(['success' => false, 'message' => 'Stat not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $stat]);
    }

    public function edit($id)
    {
        $stat = Stat::find($id);

        if (!$stat) {
            return response()->json(['success' => false, 'message' => 'Stat not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $stat]);
    }

    public function update(Request $request, $id)
    {
        $stat = Stat::find($id);

        if (!$stat) {
            return response()->json(['success' => false, 'message' => 'Stat not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:stats,title,'.$id,
            'icon' => 'nullable|string|max:255',
            'count' => 'required|integer|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $stat->update($validated);

        return response()->json(['success' => true, 'message' => 'Stat updated successfully', 'data' => $stat]);
    }

    public function destroy($id)
    {
        $stat = Stat::find($id);

        if (!$stat) {
            return response()->json(['success' => false, 'message' => 'Stat not found'], 404);
        }

        $stat->delete();

        return response()->json(['success' => true, 'message' => 'Stat deleted successfully']);
    }
}
