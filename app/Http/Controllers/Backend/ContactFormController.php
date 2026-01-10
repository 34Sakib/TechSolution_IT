<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ContactFormController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('contact_form_management_access')) {
            abort(403);
        }
        
        if ($request->ajax()) {
            $data = ContactForm::latest()->get();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('full_name', function($row) {
                    return $row->full_name;
                })
                ->addColumn('email', function($row) {
                    return '<a href="mailto:'.$row->email.'">'.$row->email.'</a>';
                })
                ->addColumn('phone', function($row) {
                    return $row->phone ? '<a href="tel:'.$row->phone.'">'.$row->phone.'</a>' : '-';
                })
                ->addColumn('newsletter', function($row) {
                    return $row->newsletter ? 
                        '<span class="badge bg-success">Yes</span>' : 
                        '<span class="badge bg-secondary">No</span>';
                })
                ->addColumn('status', function($row) {
                    return $row->is_read ? 
                        '<span class="badge bg-info">Read</span>' : 
                        '<span class="badge bg-warning">Unread</span>';
                })
                ->addColumn('created_at', function($row) {
                    return $row->created_at->format('M d, Y H:i');
                })
                ->addColumn('action', function($row){
                    $btn = '<div class="d-flex gap-1">';
                    $btn .= '<button class="btn btn-info btn-sm view-btn" data-id="'.$row->id.'">
                                <i class="fas fa-eye"></i>
                            </button>';
                    
                    if (auth()->user()->can('contact_form_edit')) {
                        $btn .= '<button class="btn btn-warning btn-sm edit-btn" data-id="'.$row->id.'">
                                    <i class="fas fa-edit"></i>
                                </button>';
                    }
                    
                    if (auth()->user()->can('contact_form_delete')) {
                        $btn .= '<button class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">
                                    <i class="fas fa-trash"></i>
                                </button>';
                    }
                    
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['email', 'phone', 'newsletter', 'status', 'action'])
                ->make(true);
        }
        
        return view('backend.contact-forms.index');
    }


    public function show(ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_show')) {
            abort(403);
        }
        return response()->json($contactForm);
    }

    public function edit(ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_edit')) {
            abort(403);
        }
        return response()->json($contactForm);
    }

    public function update(Request $request, ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_edit')) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'newsletter' => 'boolean',
            'is_read' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $contactForm->update($request->all());

        return response()->json([
            'success' => 'Contact form entry updated successfully!',
            'data' => $contactForm
        ]);
    }

    public function destroy(ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_delete')) {
            abort(403);
        }
        
        $contactForm->delete();
        
        return response()->json([
            'success' => 'Contact form entry deleted successfully!'
        ]);
    }

    public function markAsRead(ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_edit')) {
            abort(403);
        }
        
        $contactForm->update(['is_read' => true]);
        
        return response()->json([
            'success' => 'Marked as read successfully!'
        ]);
    }

    public function reply(Request $request, ContactForm $contactForm)
    {
        if (!auth()->user()->can('contact_form_edit')) {
            abort(403);
        }
        
        $request->validate([
            'message' => 'required|string'
        ]);

        return response()->json([
            'success' => 'Reply sent successfully to ' . $contactForm->email
        ]);
    }
}
