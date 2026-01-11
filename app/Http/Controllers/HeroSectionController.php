<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HeroSectionController extends Controller
{
    public function index(Request $request)
    {
        $heros = HeroSection::latest()->get();
        
        if ($request->ajax()) {
            return DataTables::of($heros)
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
        
        return view('backend.hero-section.index', compact('heros'));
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
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-ms-wmv|max:102400',
            'video_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'boolean'
        ]);

        $data = $request->except(['video', 'video_thumbnail']);
        
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = 'hero_video_' . time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/hero-section/videos'), $videoName);
            $data['video'] = 'uploads/hero-section/videos/' . $videoName;
            
            // If no thumbnail is uploaded, generate one from the video (you'll need to implement this)
            if ($request->hasFile('video_thumbnail')) {
                $thumbnail = $request->file('video_thumbnail');
                $thumbnailName = 'thumb_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('uploads/hero-section/thumbnails'), $thumbnailName);
                $data['video_thumbnail'] = 'uploads/hero-section/thumbnails/' . $thumbnailName;
            } else {
                // Optionally generate thumbnail from video
                // $data['video_thumbnail'] = $this->generateVideoThumbnail($video);
            }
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
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-ms-wmv|max:102400',
            'video_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'boolean'
        ]);

        $hero = HeroSection::find($id);
        $data = $request->except(['video', 'video_thumbnail']);

        if ($request->hasFile('video')) {
            // Delete old video and thumbnail
            if ($hero->video && file_exists(public_path($hero->video))) {
                unlink(public_path($hero->video));
            }
            if ($hero->video_thumbnail && file_exists(public_path($hero->video_thumbnail))) {
                unlink(public_path($hero->video_thumbnail));
            }

            $video = $request->file('video');
            $videoName = 'hero_video_' . time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/hero-section/videos'), $videoName);
            $data['video'] = 'uploads/hero-section/videos/' . $videoName;
            
            if ($request->hasFile('video_thumbnail')) {
                $thumbnail = $request->file('video_thumbnail');
                $thumbnailName = 'thumb_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move(public_path('uploads/hero-section/thumbnails'), $thumbnailName);
                $data['video_thumbnail'] = 'uploads/hero-section/thumbnails/' . $thumbnailName;
            }
        }

        $hero->update($data);

        return response()->json(['success' => 'Hero Section updated successfully']);
    }

    public function destroy($id)
    {
        $hero = HeroSection::find($id);
        
        // Delete video and thumbnail if they exist
        if ($hero->video && file_exists(public_path($hero->video))) {
            unlink(public_path($hero->video));
        }
        if ($hero->video_thumbnail && file_exists(public_path($hero->video_thumbnail))) {
            unlink(public_path($hero->video_thumbnail));
        }
        
        $hero->delete();

        return response()->json(['success' => 'Hero Section deleted successfully']);
    }
}
