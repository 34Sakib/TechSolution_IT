<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MapSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class MapSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!auth()->user()->can('map_section_management_access')) {
            abort(403);
        }
        
        if ($request->ajax()) {
            $data = MapSection::orderBy('sort_order', 'asc')->get();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function($row) {
                    return $row->title ?: 'Untitled';
                })
                ->addColumn('address', function($row) {
                    $address = [];
                    if ($row->address) $address[] = $row->address;
                    if ($row->city) $address[] = $row->city;
                    if ($row->state) $address[] = $row->state;
                    if ($row->country) $address[] = $row->country;
                    return implode(', ', $address) ?: '-';
                })
                ->addColumn('coordinates', function($row) {
                    if ($row->latitude && $row->longitude) {
                        return $row->latitude . ', ' . $row->longitude;
                    }
                    return '-';
                })
                ->addColumn('status', function($row) {
                    return $row->is_active ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('sort_order', function($row) {
                    return '<input type="number" class="form-control form-control-sm sort-order" 
                            value="'.$row->sort_order.'" data-id="'.$row->id.'" 
                            style="width: 80px;">';
                })
                ->addColumn('action', function($row){
                    $btn = '<div class="d-flex gap-1">';
                    $btn .= '<button class="btn btn-info btn-sm view-btn" data-id="'.$row->id.'">
                                <i class="fas fa-eye"></i>
                            </button>';
                    
                    if (auth()->user()->can('map_section_edit')) {
                        $btn .= '<button class="btn btn-warning btn-sm edit-btn" data-id="'.$row->id.'">
                                    <i class="fas fa-edit"></i>
                                </button>';
                    }
                    
                    if (auth()->user()->can('map_section_delete')) {
                        $btn .= '<button class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">
                                    <i class="fas fa-trash"></i>
                                </button>';
                    }
                    
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'sort_order', 'action', 'address'])
                ->make(true);
        }
        
        return view('backend.map-sections.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('map_section_create')) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'map_embed_url' => 'nullable|url',
            'directions_url' => 'nullable|url',
            'street_view_url' => 'nullable|url',
            'sort_order' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            // Debug: Log the request data and validation errors
            \Log::info('Request data:', $request->all());
            \Log::info('Validation errors:', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Handle checkbox default value
        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? true : false;

        $mapSection = MapSection::create($data);
        
        return response()->json([
            'success' => 'Map section created successfully!',
            'data' => $mapSection
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(MapSection $mapSection)
    {
        if (!auth()->user()->can('map_section_show')) {
            abort(403);
        }
        return response()->json(['data' => $mapSection]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MapSection $mapSection)
    {
        if (!auth()->user()->can('map_section_edit')) {
            abort(403);
        }
        return response()->json(['data' => $mapSection]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MapSection $mapSection)
    {
        if (!auth()->user()->can('map_section_edit')) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'map_embed_url' => 'nullable|url',
            'directions_url' => 'nullable|url',
            'street_view_url' => 'nullable|url',
            'sort_order' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            // Debug: Log the request data and validation errors
            \Log::info('Request data:', $request->all());
            \Log::info('Validation errors:', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Handle checkbox default value
        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? true : false;

        $mapSection->update($data);
        
        return response()->json([
            'success' => 'Map section updated successfully!',
            'data' => $mapSection
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MapSection $mapSection)
    {
        if (!auth()->user()->can('map_section_delete')) {
            abort(403);
        }
        
        $mapSection->delete();
        
        return response()->json([
            'success' => 'Map section deleted successfully!'
        ]);
    }

    /**
     * Update sort order.
     */
    public function updateSortOrder(Request $request)
    {
        if (!auth()->user()->can('map_section_edit')) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:map_sections,id',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            // Debug: Log the request data and validation errors
            \Log::info('Request data:', $request->all());
            \Log::info('Validation errors:', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $mapSection = MapSection::find($request->id);
        $mapSection->sort_order = $request->sort_order;
        $mapSection->save();
        
        return response()->json([
            'success' => 'Sort order updated successfully!'
        ]);
    }
}
