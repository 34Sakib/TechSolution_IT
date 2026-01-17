<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use Validator;

class ServiceDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::active()->get();
        return view('backend.service-details.index', compact('services'));
    }

    /**
     * Get service details for DataTable
     */
    public function getData()
    {
        $query = ServiceDetail::with('service')->select('*');
        
        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('is_active', function($row) {
                return $row->is_active 
                    ? '<span class="badge bg-success">Active</span>' 
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('service_name', function($row) {
                return $row->service ? $row->service->title : 'N/A';
            })
            ->addColumn('action', function($row) {
                $btn = '<div class="d-flex gap-1">';
                $btn .= '<button type="button" class="btn btn-info btn-sm viewBtn" data-id="'.$row->id.'"><i class="fa fa-eye"></i></button>';
                $btn .= '<button type="button" class="btn btn-warning btn-sm editBtn" data-id="'.$row->id.'"><i class="fa fa-edit"></i></button>';
                $btn .= '<button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="'.$row->id.'"><i class="fa fa-trash"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_id' => [
                'required',
                'exists:services,id',
                function ($attribute, $value, $fail) {
                    // Check if service already has details
                    $existingDetail = ServiceDetail::where('service_id', $value)->first();
                    if ($existingDetail) {
                        $fail('The selected service already has service details. Please choose a different service or edit the existing service details.');
                    }
                }
            ],
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:service_details,slug',
            'short_description' => 'nullable|string',
            'description' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('_token');
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            // Ensure uniqueness
            $count = ServiceDetail::where('slug', 'LIKE', $data['slug'] . '%')->count();
            if ($count > 0) {
                $data['slug'] = $data['slug'] . '-' . ($count + 1);
            }
        }
        
        $data['is_active'] = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : false;

        // Handle file upload
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/service-details'), $imageName);
            $data['featured_image'] = 'uploads/service-details/' . $imageName;
        }

        // Convert arrays to JSON
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = json_encode($data['features']);
        } else {
            $data['features'] = json_encode([]);
        }
        if (isset($data['technologies']) && is_array($data['technologies'])) {
            $data['technologies'] = json_encode($data['technologies']);
        } else {
            $data['technologies'] = json_encode([]);
        }

        $serviceDetail = ServiceDetail::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Service detail created successfully',
            'data' => $serviceDetail
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $serviceDetail = ServiceDetail::with('service')->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $serviceDetail
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $serviceDetail = ServiceDetail::with('service')->findOrFail($id);
        
        // Ensure features and technologies are properly formatted as arrays
        $data = $serviceDetail->toArray();
        
        try {
            $data['features'] = $serviceDetail->features ? 
                (is_array($serviceDetail->features) ? $serviceDetail->features : json_decode($serviceDetail->features, true)) : [];
            $data['technologies'] = $serviceDetail->technologies ? 
                (is_array($serviceDetail->technologies) ? $serviceDetail->technologies : json_decode($serviceDetail->technologies, true)) : [];
        } catch (\Exception $e) {
            // If JSON parsing fails, use the raw value
            $data['features'] = $serviceDetail->features ? [$serviceDetail->features] : [];
            $data['technologies'] = $serviceDetail->technologies ? [$serviceDetail->technologies] : [];
        }
        
        // Ensure we always return arrays, even if empty
        if (!is_array($data['features'])) {
            $data['features'] = $data['features'] ? [$data['features']] : [];
        }
        if (!is_array($data['technologies'])) {
            $data['technologies'] = $data['technologies'] ? [$data['technologies']] : [];
        }
        
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $serviceDetail = ServiceDetail::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:service_details,slug,' . $id . ',id',
            'short_description' => 'nullable|string',
            'description' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except(['_token', '_method']);
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            // Ensure uniqueness (exclude current record)
            $count = ServiceDetail::where('slug', 'LIKE', $data['slug'] . '%')
                                  ->where('id', '!=', $id)
                                  ->count();
            if ($count > 0) {
                $data['slug'] = $data['slug'] . '-' . ($count + 1);
            }
        }
        
        $data['is_active'] = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : false;

        // Handle file upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($serviceDetail->featured_image && file_exists(public_path($serviceDetail->featured_image))) {
                unlink(public_path($serviceDetail->featured_image));
            }
            
            $image = $request->file('featured_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/service-details'), $imageName);
            $data['featured_image'] = 'uploads/service-details/' . $imageName;
        }

        // Convert arrays to JSON
        if (isset($data['features'])) {
            $data['features'] = json_encode($data['features']);
        } else {
            $data['features'] = json_encode([]);
        }
        
        if (isset($data['technologies'])) {
            $data['technologies'] = json_encode($data['technologies']);
        } else {
            $data['technologies'] = json_encode([]);
        }

        $serviceDetail->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Service detail updated successfully',
            'data' => $serviceDetail
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $serviceDetail = ServiceDetail::findOrFail($id);
        
        // Delete featured image if exists
        if ($serviceDetail->featured_image && file_exists(public_path($serviceDetail->featured_image))) {
            unlink(public_path($serviceDetail->featured_image));
        }
        
        $serviceDetail->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Service detail deleted successfully'
        ]);
    }
    
    /**
     * Generate slug from title
     */
    public function generateSlug(Request $request)
    {
        $slug = Str::slug($request->title);
        $count = ServiceDetail::where('slug', 'LIKE', $slug . '%')->count();
        
        return response()->json([
            'status' => 'success',
            'slug' => $count ? $slug . '-' . ($count + 1) : $slug
        ]);
    }
    
    /**
     * Get available services that don't have service details yet
     */
    public function getAvailableServices()
    {
        $usedServiceIds = ServiceDetail::pluck('service_id')->toArray();
        $availableServices = Service::active()
            ->whereNotIn('id', $usedServiceIds)
            ->orderBy('display_order')
            ->orderBy('title')
            ->get(['id', 'title']);
            
        return response()->json([
            'status' => 'success',
            'data' => $availableServices
        ]);
    }
}
