<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HeroSectionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = HeroSection::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    return $row->status ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) {
                    $btn = '<a href="#" class="btn btn-sm btn-info view-hero me-1" data-id="'.$row->id.'" title="View"><i class="fas fa-eye"></i></a>';
                    $btn .= '<a href="#" class="btn btn-sm btn-primary edit-hero me-1" data-id="'.$row->id.'" title="Edit"><i class="fas fa-edit"></i></a>';
                    $btn .= '<a href="#" class="btn btn-sm btn-danger delete-hero" data-id="'.$row->id.'" title="Delete"><i class="fas fa-trash"></i></a>';
                    return '<div class="d-flex">' . $btn . '</div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('backend.hero-section.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'button1_text' => 'required|string|max:255',
            'button1_url' => 'required|string|max:255',
            'button2_text' => 'required|string|max:255',
            'button2_url' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/hero-section'), $imageName);
            $data['image'] = 'uploads/hero-section/' . $imageName;
        }

        HeroSection::create($data);

        return response()->json(['success' => 'Hero Section created successfully']);
    }

    public function edit($id)
    {
        $hero = HeroSection::find($id);
        return response()->json($hero);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'button1_text' => 'required|string|max:255',
            'button1_url' => 'required|string|max:255',
            'button2_text' => 'required|string|max:255',
            'button2_url' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean'
        ]);

        $hero = HeroSection::find($id);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($hero->image && file_exists(public_path($hero->image))) {
                unlink(public_path($hero->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/hero-section'), $imageName);
            $data['image'] = 'uploads/hero-section/' . $imageName;
        }

        $hero->update($data);

        return response()->json(['success' => 'Hero Section updated successfully']);
    }

    public function destroy($id)
    {
        $hero = HeroSection::find($id);
        
        if ($hero->image && file_exists(public_path($hero->image))) {
            unlink(public_path($hero->image));
        }
        
        $hero->delete();

        return response()->json(['success' => 'Hero Section deleted successfully']);
    }
}
