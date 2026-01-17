<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $services = Service::latest();
            return DataTables::of($services)
                ->addIndexColumn()
                ->addColumn('icon_img', fn($s)=> '<i class="'.$s->icon.' fa-lg text-primary"></i>')
                ->addColumn('is_active', fn($s)=> $s->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->addColumn('action', function($s){
                    return '
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-info view-service" data-id="'.$s->id.'"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-secondary edit-service" data-id="'.$s->id.'"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger delete-service" data-id="'.$s->id.'"><i class="fas fa-trash"></i></button>
                    </div>';
                })
                ->rawColumns(['icon_img','is_active','action'])
                ->make(true);
        }
        return view('backend.services.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=>'required|string|max:255|unique:services,title',
            'description'=>'nullable|string',
            'icon'=>'required|string|max:100',
            'is_active'=>'nullable|boolean',
            'sort_order'=>'nullable|integer',
        ]);
        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);
        $service = Service::create($validated);

        return response()->json(['success'=>true,'message'=>'Service saved successfully','data'=>$service]);
    }

    public function show($id)
    {
        try {
            $service = Service::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $service
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function edit($id)
    {
        try {
            $service = Service::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $service
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $service = Service::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'required|string|max:255|unique:services,title,'.$id,
                'description' => 'nullable|string',
                'icon' => 'required|string|max:100',
                'is_active' => 'nullable|boolean',
                'sort_order' => 'nullable|integer',
            ]);
            
            $validated['slug'] = Str::slug($validated['title']);
            $validated['is_active'] = $request->boolean('is_active');
            $validated['sort_order'] = $request->input('sort_order', 0);
            
            $service->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Service updated successfully',
                'data' => $service
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update service',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $service = Service::findOrFail($id);
            $service->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Service deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete service',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available services that don't have service details yet
     */
    public function getAvailableServices()
    {
        try {
            $usedServiceIds = ServiceDetail::pluck('service_id')->toArray();
            $availableServices = Service::whereNotIn('id', $usedServiceIds)
                ->active()
                ->get(['id', 'title']);
            
            return response()->json([
                'status' => 'success',
                'data' => $availableServices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get available services',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
