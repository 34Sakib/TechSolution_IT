<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Value;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ValueController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:value_management_access', ['only' => ['index', 'show']]);
        $this->middleware('permission:value_create', ['only' => ['store']]);
        $this->middleware('permission:value_edit', ['only' => ['update']]);
        $this->middleware('permission:value_delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Value::select('*');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($row) {
                    return $row->icon ?: '';
                })
                ->addColumn('status', function ($row) {
                    return $row->is_active
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button class="btn btn-sm btn-info view-btn" data-id="' . $row->id . '" title="View"><i class="fas fa-eye"></i></button> ';
                    $btn .= '<button class="btn btn-sm btn-primary edit-btn" data-id="' . $row->id . '" title="Edit"><i class="fas fa-edit"></i></button> ';
                    $btn .= '<button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '" title="Delete"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['icon', 'status', 'action'])
                ->make(true);
        }

        return view('backend.values.index');
    }

    public function store(Request $request)
    {
        $this->authorize('value_create');
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        Value::create($request->all());

        return response()->json(['success' => 'Value created successfully.']);
    }
    public function edit($id)
    {
        $value = Value::findOrFail($id);
        return response()->json($value);
    }

    public function show(Value $value)
    {
        return response()->json($value);
    }

    public function update(Request $request, Value $value)
    {
        $this->authorize('value_edit');
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $value->update($request->all());

        return response()->json(['success' => 'Value updated successfully.']);
    }

    public function destroy(Value $value)
    {
        $this->authorize('value_delete');
        $value->delete();
        return response()->json(['success' => 'Value deleted successfully.']);
    }
}
