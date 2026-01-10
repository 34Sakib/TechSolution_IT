<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{

    public function index()
    {
        $portfolios = Portfolio::ordered()->get();
        
        return view('backend.portfolios.index', [
            'portfolios' => $portfolios,
            'editPortfolio' => null
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'technologies' => ['nullable', 'string'],
            'completion_date' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048']
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('portfolios', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio created successfully.');
    }

    public function show($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        return response()->json(['portfolio' => $portfolio]);
    }

    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolios = Portfolio::ordered()->get();
        
        return view('backend.portfolios.index', [
            'portfolios' => $portfolios,
            'editPortfolio' => $portfolio
        ]);
    }

    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'technologies' => ['nullable', 'string'],
            'completion_date' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048']
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('portfolios', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio updated successfully.');
    }

    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        // Delete image if exists
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio deleted successfully.');
    }

    public function getData(Request $request)
    {
        $portfolios = Portfolio::ordered()->get();
        
        return response()->json(['data' => $portfolios]);
    }
}
