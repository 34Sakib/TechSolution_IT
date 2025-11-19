<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Benefit;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BenefitController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:benefit_management_access', ['only' => ['index']]);
        $this->middleware('permission:benefit_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:benefit_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:benefit_delete', ['only' => ['destroy']]);
        $this->middleware('permission:benefit_show', ['only' => ['show']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $benefits = Benefit::select('*');
            return DataTables::of($benefits)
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
                ->rawColumns(['action', 'is_active'])
                ->make(true);
        }
        return view('backend.benefits.index');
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

        $benefit = Benefit::updateOrCreate(
            ['id' => $request->id],
            $request->all()
        );

        return response()->json(['success' => 'Benefit saved successfully.']);
    }

    public function show($id)
    {
        $benefit = Benefit::find($id);
        return response()->json($benefit);
    }

    public function destroy($id)
    {
        Benefit::find($id)->delete();
        return response()->json(['success' => 'Benefit deleted successfully.']);
    }
}
