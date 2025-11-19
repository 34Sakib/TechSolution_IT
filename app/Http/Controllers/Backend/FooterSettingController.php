<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FooterSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = FooterSetting::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<button class="btn btn-info btn-sm view-footer" data-id="'.$row->id.'"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button class="btn btn-warning btn-sm ms-1 edit-footer" data-id="'.$row->id.'"><i class="fas fa-edit"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.footer.index');
    }

    public function store(Request $request)
    {
        if (FooterSetting::count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Only one footer record is allowed. Please edit the existing data.'
            ]);
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'facebook_url' => 'nullable|string|max:255',
            'twitter_url' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $footer = FooterSetting::create($validated);

        return response()->json(['success' => true, 'message' => 'Footer created successfully!', 'data' => $footer]);
    }

    public function show($id)
    {
        $footer = FooterSetting::find($id);

        if (!$footer) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $footer]);
    }

    public function edit($id)
    {
        $footer = FooterSetting::find($id);

        if (!$footer) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $footer]);
    }

    public function update(Request $request, $id)
    {
        $footer = FooterSetting::find($id);

        if (!$footer) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'facebook_url' => 'nullable|string|max:255',
            'twitter_url' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $footer->update($validated);

        return response()->json(['success' => true, 'message' => 'Footer updated successfully!', 'data' => $footer]);
    }
}
