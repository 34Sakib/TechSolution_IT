<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactInformation;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ContactInformationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:contact_information_management_access', ['only' => ['index', 'show']]);
        $this->middleware('permission:contact_information_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:contact_information_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:contact_information_delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
{
    if ($request->ajax()) {
        $data = ContactInformation::orderBy('order')->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('status', function($row) {
                // Return raw integer for JS to render badge
                return $row->is_active; // 1 or 0
            })
            ->addColumn('action', function($row) {
                $editUrl = route('admin.contact-information.edit', $row->id);
                $viewUrl = route('admin.contact-information.show', $row->id);
                $deleteUrl = route('admin.contact-information.destroy', $row->id);
                
                $btn = '<div class="d-flex gap-1">';
                $btn .= '<button data-url="'.$viewUrl.'" class="btn btn-sm btn-primary view-btn" title="View"><i class="fas fa-eye"></i></button>';
                $btn .= '<button data-url="'.$editUrl.'" class="btn btn-sm btn-info edit-btn" title="Edit"><i class="fas fa-edit"></i></button>';
                $btn .= '<button data-url="'.$deleteUrl.'" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="fas fa-trash"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    return view('backend.contact-information.index');
}


    public function create()
    {
        return view('backend.contact-information.form', [
            'types' => ContactInformation::TYPES,
            'contact' => new ContactInformation()
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:' . implode(',', array_keys(ContactInformation::TYPES)),
                'value' => 'required|string|max:255',
                'icon' => 'nullable|string|max:255',
                'link' => 'nullable|url|max:255',
                'is_active' => 'sometimes|boolean',
                'order' => 'nullable|integer|min:0'
            ]);

            // Set default values
            $validated['is_active'] = $request->has('is_active') ? $request->is_active : true;
            $validated['order'] = $request->order ?? 0;

            $contact = ContactInformation::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Contact information created successfully!',
                'data' => $contact
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating contact information: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the contact information.'
            ], 500);
        }
    }

    public function show(ContactInformation $contactInformation)
    {
        return response()->json($contactInformation);
    }

    public function edit(ContactInformation $contactInformation)
    {
        return response()->json($contactInformation);
    }

    public function update(Request $request, $id)
    {
        try {
            $contactInformation = ContactInformation::findOrFail($id);
            
            $validated = $request->validate([
                'type' => 'sometimes|in:' . implode(',', array_keys(ContactInformation::TYPES)),
                'value' => 'sometimes|string|max:255',
                'icon' => 'nullable|string|max:255',
                'link' => 'nullable|url|max:255',
                'is_active' => 'sometimes|boolean',
                'order' => 'nullable|integer|min:0'
            ]);

            // Ensure is_active is properly cast to boolean
            if (isset($validated['is_active'])) {
                $validated['is_active'] = (bool)$validated['is_active'];
            }

            $contactInformation->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Contact information updated successfully!',
                'data' => $contactInformation
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Contact information not found.'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Error updating contact information: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the contact information.'
            ], 500);
        }
    }

    public function destroy(ContactInformation $contactInformation)
    {
        $contactInformation->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Contact information deleted successfully!'
        ]);
    }
}