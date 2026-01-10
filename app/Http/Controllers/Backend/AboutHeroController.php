<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutHero;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class AboutHeroController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:about_hero_view', ['only' => ['index', 'show']]);
        $this->middleware('permission:about_hero_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:about_hero_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:about_hero_delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AboutHero::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button type="button" class="btn btn-primary btn-sm editBtn" data-id="'.$row->id.'"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button type="button" class="btn btn-info btn-sm viewBtn" data-id="'.$row->id.'"><i class="fas fa-eye"></i></button>';
                    $btn .= '<button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="'.$row->id.'"><i class="fas fa-trash"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('status', function($row){
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('image_preview', function($row){
                    if ($row->image) {
                        return '<img src="'.asset('storage/'.$row->image).'" class="img-thumbnail" style="max-height: 50px;">';
                    }
                    return '';
                })
                ->rawColumns(['action', 'status', 'image_preview'])
                ->make(true);
        }

        return view('backend.about.hero.index');
    }

    public function store(Request $request)
    {
        // Check if hero section already exists
        if (AboutHero::exists()) {
            return response()->json([
                'error' => 'Only one hero section can exist. Please edit the existing one instead.'
            ], 422);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_link' => 'nullable|url',
            'button_text' => 'required|string|max:50',
            'button_link' => 'required|string|max:255',
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0'
        ]);

        $data = $request->except(['_token', 'image', 'background_image']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('about/hero', 'public');
        }

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('about/hero/backgrounds', 'public');
        }

        AboutHero::create($data);

        return response()->json(['success' => 'About Hero created successfully.']);
    }

    public function show($id)
    {
        $hero = AboutHero::findOrFail($id);
        if ($hero->image) {
            $hero->image_url = asset('storage/'.$hero->image);
        }
        if ($hero->background_image) {
            $hero->background_image_url = asset('storage/'.$hero->background_image);
        }
        return response()->json($hero);
    }
    
    public function edit($id)
    {
        $hero = AboutHero::findOrFail($id);
        if ($hero->image) {
            $hero->image_url = asset('storage/'.$hero->image);
        }
        if ($hero->background_image) {
            $hero->background_image_url = asset('storage/'.$hero->background_image);
        }
        return response()->json($hero);
    }

    public function update(Request $request, $id)
    {
        $hero = AboutHero::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_link' => 'nullable|url',
            'button_text' => 'required|string|max:50',
            'button_link' => 'required|string|max:255',
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0'
        ]);

        $data = $request->except(['_token', '_method', 'image', 'background_image']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($hero->image) {
                Storage::disk('public')->delete($hero->image);
            }
            $data['image'] = $request->file('image')->store('about/hero', 'public');
        }

        if ($request->hasFile('background_image')) {
            // Delete old background image if exists
            if ($hero->background_image) {
                Storage::disk('public')->delete($hero->background_image);
            }
            $data['background_image'] = $request->file('background_image')->store('about/hero/backgrounds', 'public');
        }

        $hero->update($data);

        return response()->json(['success' => 'About Hero updated successfully.']);
    }

    public function destroy($id)
    {
        $hero = AboutHero::findOrFail($id);
        if ($hero->image) {
            Storage::disk('public')->delete($hero->image);
        }
        if ($hero->background_image) {
            Storage::disk('public')->delete($hero->background_image);
        }
        $hero->delete();
        
        return response()->json(['success' => 'About Hero deleted successfully.']);
    }
}
