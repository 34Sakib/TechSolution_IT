<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FAQController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $faqs = FAQ::latest();
            return DataTables::of($faqs)
                ->addIndexColumn()
                ->addColumn('status', fn($faq)=> $faq->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->addColumn('action', function($faq){
                    return '
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-info viewBtn" data-id="'.$faq->id.'"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-secondary editBtn" data-id="'.$faq->id.'"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger deleteBtn" data-id="'.$faq->id.'"><i class="fas fa-trash"></i></button>
                    </div>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.faq.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'=>'required|string|max:255',
            'answer'=>'required|string',
            'display_order'=>'nullable|integer|min:0',
            'status'=>'nullable|boolean',
        ]);
        $validated['status'] = $request->boolean('status');
        $validated['display_order'] = $validated['display_order'] ?? 0;
        
        $faq = FAQ::create($validated);

        return response()->json(['status'=>true,'message'=>'FAQ saved successfully','data'=>$faq]);
    }

    public function show($id)
    {
        try {
            $faq = FAQ::findOrFail($id);
            return response()->json($faq);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'FAQ not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function edit($id)
    {
        try {
            $faq = FAQ::findOrFail($id);
            return response()->json($faq);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'FAQ not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $faq = FAQ::findOrFail($id);
            
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string',
                'display_order' => 'nullable|integer|min:0',
                'status' => 'nullable|boolean',
            ]);
            
            $validated['status'] = $request->boolean('status');
            $validated['display_order'] = $validated['display_order'] ?? 0;
            
            $faq->update($validated);

            return response()->json([
                'status' => true,
                'message' => 'FAQ updated successfully',
                'data' => $faq
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update FAQ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $faq = FAQ::findOrFail($id);
            $faq->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'FAQ deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete FAQ',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}