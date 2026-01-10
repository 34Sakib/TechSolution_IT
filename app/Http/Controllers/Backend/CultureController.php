<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Culture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CultureController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:culture_management_access', ['only' => ['index']]);
        $this->middleware('permission:culture_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:culture_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:culture_delete', ['only' => ['destroy']]);
        $this->middleware('permission:culture_show', ['only' => ['show']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $cultures = Culture::select('*');
            return DataTables::of($cultures)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $viewBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info viewBtn" title="View"><i class="fas fa-eye"></i></button>';
                    $editBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-primary editBtn" title="Edit"><i class="fas fa-edit"></i></button>';
                    $deleteBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-danger deleteBtn" title="Delete"><i class="fas fa-trash"></i></button>';
                    return '<div class="d-flex gap-2">' . $viewBtn . $editBtn . $deleteBtn . '</div>';
                })
                ->editColumn('is_active', function($row) {
                    return $row->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->editColumn('icon', function($row) {
                    return $row->icon ? '<i class="'.$row->icon.'"></i> ' . $row->icon : 'No Icon';
                })
                ->rawColumns(['action', 'is_active', 'icon'])
                ->make(true);
        }
        return view('backend.cultures.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        $data = $request->except('_token');
        $data['is_active'] = $request->has('is_active');


        Culture::create($data);

        return response()->json(['success' => 'Culture created successfully.']);
    }

    public function show($id)
    {
        $culture = Culture::findOrFail($id);
        return response()->json($culture);
    }

    public function edit($id)
    {
        $culture = Culture::findOrFail($id);
        return response()->json($culture);
    }

    public function update(Request $request, $id)
    {
        $culture = Culture::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        $data = $request->except(['_token', '_method']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if exists
        }

        $culture->update($data);

        return response()->json(['success' => 'Culture updated successfully.']);
    }

    public function destroy($id)
    {
        $culture = Culture::findOrFail($id);
        if ($culture->image) {
            Storage::disk('public')->delete($culture->image);
        }
        $culture->delete();
        
        return response()->json(['success' => 'Culture deleted successfully.']);
    }
}
