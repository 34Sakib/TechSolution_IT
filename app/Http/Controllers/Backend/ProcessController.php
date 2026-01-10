<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Process;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ProcessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:process_management_access', ['only' => ['index']]);
        $this->middleware('permission:process_show', ['only' => ['show']]);
        $this->middleware('permission:process_create', ['only' => ['store']]);
        $this->middleware('permission:process_edit', ['only' => ['update']]);
        $this->middleware('permission:process_delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Process::select('*')->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    return $row->status 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) {
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button type="button" data-id="'.$row->id.'" class="btn btn-primary btn-sm viewBtn"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button type="button" data-id="'.$row->id.'" class="btn btn-info btn-sm editBtn"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button type="button" data-id="'.$row->id.'" class="btn btn-danger btn-sm deleteBtn"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('backend.process.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string|max:100',
            'step_number' => 'required|integer|min:1',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $process = Process::create([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon,
            'step_number' => $request->step_number,
            'status' => $request->status ?? true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Process created successfully',
            'data' => $process
        ]);
    }

    public function show($id)
    {
        $process = Process::findOrFail($id);
        return response()->json($process);
    }

    public function update(Request $request, $id)
    {
        $process = Process::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string|max:100',
            'step_number' => 'required|integer|min:1',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $process->update([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon,
            'step_number' => $request->step_number,
            'status' => $request->status ?? true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Process updated successfully',
            'data' => $process
        ]);
    }

    public function destroy($id)
    {
        $process = Process::findOrFail($id);
        $process->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Process deleted successfully'
        ]);
    }
}
