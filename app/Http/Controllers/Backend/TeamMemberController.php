<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource or return DataTables JSON.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = TeamMember::query();
            
            // Get total records count
            $totalData = TeamMember::count();
            
            // Handle search
            $search = $request->input('search.value');
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                });
            }

            // Get filtered count
            $totalFiltered = $query->count();

            // Handle ordering
            $orderColumn = $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'asc');
            $columns = ['id', 'name', 'position', 'is_active'];
            
            if (isset($columns[$orderColumn])) {
                $query->orderBy($columns[$orderColumn], $orderDir);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            // Handle pagination
            $limit = $request->input('length', 10);
            $start = $request->input('start', 0);
            
            $teamMembers = $query->skip($start)->take($limit)->get();

            $data = [];
            $startCount = $start + 1;
            
            foreach ($teamMembers as $member) {
                $imageUrl = $member->image 
                    ? asset('storage/' . $member->image)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($member->name) . '&background=random';
                
                $image = '<img src="' . $imageUrl . '" alt="' . $member->name . '" class="img-thumbnail rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">';
                
                $status = $member->is_active 
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-secondary">Inactive</span>';
                    
                $actionButtons = '<div class="btn-group">';
                $actionButtons .= '<button type="button" class="btn btn-sm btn-warning edit-btn" data-id="' . $member->id . '" title="Edit">';
                $actionButtons .= '<i class="fas fa-edit"></i>';
                $actionButtons .= '</button>';
                $actionButtons .= '<button type="button" class="btn btn-sm btn-danger delete-btn ms-2" data-id="' . $member->id . '" title="Delete">';
                $actionButtons .= '<i class="fas fa-trash"></i>';
                $actionButtons .= '</button>';
                $actionButtons .= '</div>';
                
                $data[] = [
                    'DT_RowIndex' => $startCount++,
                    'image' => $image,
                    'name' => $member->name,
                    'position' => $member->position,
                    'is_active' => $status,
                    'action' => $actionButtons
                ];
            }

            $json_data = [
                'draw' => intval($request->input('draw')),
                'recordsTotal' => intval($totalData),
                'recordsFiltered' => intval($totalFiltered),
                'data' => $data
            ];

            return response()->json($json_data);
        }

        // For non-AJAX request (first page load)
        return view('backend.team-members.index');
    }

    /**
     * Store a new team member.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['_token', 'image']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('team-members', 'public');
        }

        TeamMember::create($data);

        return response()->json(['message' => 'Team member added successfully!']);
    }

    /**
     * Fetch single member data for edit modal.
     */
    public function edit($id)
    {
        $member = TeamMember::find($id);

        if (!$member) {
            return response()->json(['error' => 'Team member not found'], 404);
        }

        return response()->json($member);
    }

    /**
     * Update the specified team member.
     */
    public function update(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['_token', '_method', 'image']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($member->image && Storage::disk('public')->exists($member->image)) {
                Storage::disk('public')->delete($member->image);
            }
            $data['image'] = $request->file('image')->store('team-members', 'public');
        }

        $member->update($data);

        return response()->json(['message' => 'Team member updated successfully!']);
    }

    /**
     * Remove a team member from storage.
     */
    public function destroy($id)
    {
        $member = TeamMember::find($id);

        if (!$member) {
            return response()->json(['error' => 'Team member not found'], 404);
        }

        if ($member->image && Storage::disk('public')->exists($member->image)) {
            Storage::disk('public')->delete($member->image);
        }

        $member->delete();

        return response()->json(['message' => 'Team member deleted successfully!']);
    }
}
