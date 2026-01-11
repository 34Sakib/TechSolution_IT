<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class HeroSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $heros = HeroSection::latest()->get();
        return view('backend.hero-section.index', compact('heros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Check if hero section already exists
        if (HeroSection::exists()) {
            return redirect()->route('hero-sections.index')
                ->with('error', 'A hero section already exists. You can only edit the existing one.');
        }
        
        return view('backend.hero-section.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if hero section already exists
        if (HeroSection::exists()) {
            throw ValidationException::withMessages([
                'general' => 'A hero section already exists. You can only edit the existing one.'
            ]);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'button1_text' => 'nullable|string|max:255',
            'button1_url' => 'nullable|url',
            'button2_text' => 'nullable|string|max:255',
            'button2_url' => 'nullable|url',
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400',
            'video_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean'
        ]);

        $data = $request->except(['video', 'video_thumbnail']);

        // Handle video upload
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = 'hero_video_' . time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/hero-section/videos'), $videoName);
            $data['video'] = 'uploads/hero-section/videos/' . $videoName;
        }

        // Handle thumbnail upload
        if ($request->hasFile('video_thumbnail')) {
            $thumbnail = $request->file('video_thumbnail');
            $thumbnailName = 'hero_thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/hero-section/thumbnails'), $thumbnailName);
            $data['video_thumbnail'] = 'uploads/hero-section/thumbnails/' . $thumbnailName;
        }

        HeroSection::create($data);

        return redirect()->route('hero-sections.index')
            ->with('success', 'Hero section created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(HeroSection $heroSection)
    {
        return response()->json($heroSection);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HeroSection $heroSection)
    {
        return response()->json($heroSection);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HeroSection $heroSection)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'button1_text' => 'nullable|string|max:255',
            'button1_url' => 'nullable|url',
            'button2_text' => 'nullable|string|max:255',
            'button2_url' => 'nullable|url',
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400',
            'video_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean'
        ]);

        $data = $request->except(['video', 'video_thumbnail']);

        // Handle video upload
        if ($request->hasFile('video')) {
            // Delete old video if exists
            if ($heroSection->video && file_exists(public_path($heroSection->video))) {
                unlink(public_path($heroSection->video));
            }
            
            $video = $request->file('video');
            $videoName = 'hero_video_' . time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/hero-section/videos'), $videoName);
            $data['video'] = 'uploads/hero-section/videos/' . $videoName;
        }

        // Handle thumbnail upload
        if ($request->hasFile('video_thumbnail')) {
            // Delete old thumbnail if exists
            if ($heroSection->video_thumbnail && file_exists(public_path($heroSection->video_thumbnail))) {
                unlink(public_path($heroSection->video_thumbnail));
            }
            
            $thumbnail = $request->file('video_thumbnail');
            $thumbnailName = 'hero_thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/hero-section/thumbnails'), $thumbnailName);
            $data['video_thumbnail'] = 'uploads/hero-section/thumbnails/' . $thumbnailName;
        }

        $heroSection->update($data);

        return redirect()->route('hero-sections.index')
            ->with('success', 'Hero section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSection $heroSection)
    {
        // Delete video file if exists
        if ($heroSection->video && file_exists(public_path($heroSection->video))) {
            unlink(public_path($heroSection->video));
        }

        // Delete thumbnail file if exists
        if ($heroSection->video_thumbnail && file_exists(public_path($heroSection->video_thumbnail))) {
            unlink(public_path($heroSection->video_thumbnail));
        }

        $heroSection->delete();

        return redirect()->route('hero-sections.index')
            ->with('success', 'Hero section deleted successfully.');
    }
}
