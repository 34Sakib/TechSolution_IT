<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PricingPlanController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('permission:pricing_plan_management_access', ['only' => ['index']]);
        $this->middleware('permission:pricing_plan_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pricing_plan_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:pricing_plan_delete', ['only' => ['destroy']]);
        $this->middleware('permission:pricing_plan_show', ['only' => ['show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $plans = PricingPlan::select(['id', 'name', 'price', 'period', 'is_featured', 'is_active', 'sort_order', 'created_at']);
            
            return DataTables::of($plans)
                ->addIndexColumn()
                ->editColumn('price', function($plan) {
                    return '$' . number_format($plan->price, 2) . '/' . $plan->period;
                })
                ->editColumn('is_featured', function($plan) {
                    $status = $plan->is_featured ? 'success' : 'secondary';
                    $text = $plan->is_featured ? 'Yes' : 'No';
                    return '<span class="badge bg-' . $status . '">' . $text . '</span>';
                })
                ->editColumn('is_active', function($plan) {
                    $status = $plan->is_active ? 'success' : 'secondary';
                    $text = $plan->is_active ? 'Active' : 'Inactive';
                    return '<span class="badge bg-' . $status . '">' . $text . '</span>';
                })
                ->addColumn('action', function($plan) {
                    $btn = '<div class="btn-group">';
                    $btn .= '<button type="button" class="btn btn-sm btn-info view-plan" data-id="' . $plan->id . '" title="View"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button type="button" class="btn btn-sm btn-primary edit-plan" data-id="' . $plan->id . '" title="Edit"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button type="button" class="btn btn-sm btn-danger delete-plan" data-id="' . $plan->id . '" title="Delete"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['is_featured', 'is_active', 'action'])
                ->make(true);
        }

        return view('backend.pricing-plans.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'period' => 'required|in:day,week,month,year',
            'description' => 'nullable|string',
            'features' => 'required|array|min:1',
            'features.*' => 'required|string|max:255',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
            'button_text' => 'required|string|max:50',
            'button_link' => 'nullable|url',
        ]);

        try {
            DB::beginTransaction();
            
            $plan = new PricingPlan();
            $plan->name = $validated['name'];
            $plan->price = $validated['price'];
            $plan->period = $validated['period'];
            $plan->description = $validated['description'] ?? null;
            $plan->features = $validated['features'];
            $plan->is_featured = $validated['is_featured'] ?? false;
            $plan->is_active = $validated['is_active'] ?? true;
            $plan->sort_order = $validated['sort_order'] ?? 0;
            $plan->button_text = $validated['button_text'];
            $plan->button_link = $validated['button_link'] ?? null;
            $plan->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Pricing plan created successfully.',
                'data' => $plan
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create pricing plan. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $plan = PricingPlan::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $plan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load pricing plan data. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $plan = PricingPlan::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $plan,
            'features' => $plan->features
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'period' => 'required|in:day,week,month,year',
            'description' => 'nullable|string',
            'features' => 'required|array|min:1',
            'features.*' => 'required|string|max:255',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
            'button_text' => 'required|string|max:50',
            'button_link' => 'nullable|url',
        ]);

        try {
            DB::beginTransaction();
            
            $plan = PricingPlan::findOrFail($id);
            $plan->name = $validated['name'];
            $plan->price = $validated['price'];
            $plan->period = $validated['period'];
            $plan->description = $validated['description'] ?? null;
            $plan->features = $validated['features'];
            $plan->is_featured = $validated['is_featured'] ?? false;
            $plan->is_active = $validated['is_active'] ?? true;
            $plan->sort_order = $validated['sort_order'] ?? 0;
            $plan->button_text = $validated['button_text'];
            $plan->button_link = $validated['button_link'] ?? null;
            $plan->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Pricing plan updated successfully.',
                'data' => $plan
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update pricing plan. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $plan = PricingPlan::findOrFail($id);
            $plan->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Pricing plan deleted successfully.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete pricing plan. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus($id)
    {
        try {
            $plan = PricingPlan::findOrFail($id);
            $plan->is_active = !$plan->is_active;
            $plan->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.',
                'is_active' => $plan->is_active
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the featured status of the specified resource.
     */
    public function updateFeatured($id)
    {
        try {
            $plan = PricingPlan::findOrFail($id);
            $plan->is_featured = !$plan->is_featured;
            $plan->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Featured status updated successfully.',
                'is_featured' => $plan->is_featured
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update featured status. ' . $e->getMessage()
            ], 500);
        }
    }
}
