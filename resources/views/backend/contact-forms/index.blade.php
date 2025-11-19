@extends('backend.layouts.master')

@section('title', 'Contact Forms Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        margin-left: -50%;
        margin-top: -25px;
        padding-top: 20px;
        text-align: center;
        font-size: 1.2em;
    }
    .badge-status {
        font-size: 0.85rem;
        padding: 0.35em 0.6em;
    }
    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Contact Form Submissions</h4>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="contactFormsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Newsletter</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Contact Modal -->
<div class="modal fade" id="viewContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title">Contact Form Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="viewContactContent"></div>
                <hr>
                <h6>Reply to Customer</h6>
                <form id="replyForm">
                    @csrf
                    <input type="hidden" id="reply-id">
                    <div class="mb-3">
                        <label for="reply-message" class="form-label">Reply Message</label>
                        <textarea class="form-control" id="reply-message" rows="4" placeholder="Type your reply here..."></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Reply</button>
                        <div>
                            <button type="button" class="btn btn-success mark-read-btn me-2"><i class="fas fa-check"></i> Mark as Read</button>
                            <button type="button" class="btn btn-danger delete-btn"><i class="fas fa-trash"></i> Delete</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Contact Modal -->
<div class="modal fade" id="editContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">Edit Contact Form Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm">
                @csrf
                <input type="hidden" id="edit-id" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" id="edit-first-name" name="first_name" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="edit-last-name" name="last_name" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit-email" name="email" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit-phone" name="phone" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <input type="text" class="form-control" id="edit-company" name="company" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" id="edit-subject" name="subject" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" id="edit-message" name="message" rows="3" readonly></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="edit-newsletter" name="newsletter" value="1" disabled>
                        <label class="form-check-label">Subscribed to newsletter</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="edit-is-read" name="is_read" value="1">
                        <label class="form-check-label">Mark as Read</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    const viewModal = new bootstrap.Modal(document.getElementById('viewContactModal'));
    const editModal = new bootstrap.Modal(document.getElementById('editContactModal'));

    const table = $('#contactFormsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.contact-forms.index") }}',
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'full_name', name: 'full_name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'subject', name: 'subject' },
            { data: 'newsletter', name: 'newsletter', render: data => data ? '<span class="badge bg-success badge-status">Yes</span>' : '<span class="badge bg-secondary badge-status">No</span>' },
            { data: 'is_read', name: 'is_read', render: data => data ? '<span class="badge bg-info badge-status">Read</span>' : '<span class="badge bg-warning badge-status">Unread</span>' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // View Contact
    $(document).on('click', '.view-btn', function() {
        const id = $(this).data('id');
        $.get(`{{ route("admin.contact-forms.show", "") }}/${id}`, res => {
            let html = `<p><strong>Name:</strong> ${res.full_name}</p>
                        <p><strong>Email:</strong> ${res.email}</p>
                        <p><strong>Phone:</strong> ${res.phone || '-'}</p>
                        <p><strong>Company:</strong> ${res.company || '-'}</p>
                        <p><strong>Subject:</strong> ${res.subject}</p>
                        <p><strong>Newsletter:</strong> ${res.newsletter ? '<span class="badge bg-success badge-status">Yes</span>' : '<span class="badge bg-secondary badge-status">No</span>'}</p>
                        <p><strong>Status:</strong> ${res.is_read ? '<span class="badge bg-info badge-status">Read</span>' : '<span class="badge bg-warning badge-status">Unread</span>'}</p>
                        <p><strong>Date:</strong> ${new Date(res.created_at).toLocaleString()}</p>
                        <hr>
                        <p><strong>Message:</strong></p><p>${res.message}</p>`;
            $('#viewContactContent').html(html);
            $('#reply-id').val(res.id);
            viewModal.show();
        });
    });

    // Edit Contact
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        $.get(`{{ route("admin.contact-forms.edit", ":id") }}`.replace(':id', id), res => {
            $('#edit-id').val(res.id);
            $('#edit-first-name').val(res.first_name);
            $('#edit-last-name').val(res.last_name);
            $('#edit-email').val(res.email);
            $('#edit-phone').val(res.phone);
            $('#edit-company').val(res.company);
            $('#edit-subject').val(res.subject);
            $('#edit-message').val(res.message);
            $('#edit-newsletter').prop('checked', res.newsletter);
            $('#edit-is-read').prop('checked', res.is_read);
            editModal.show();
        });
    });

    // Update Status
    $('#editForm').submit(function(e) {
        e.preventDefault();
        console.log('Edit form submission triggered'); // Test log
        
        const id = $('#edit-id').val();
        
        // Debug: Log form data being sent
        const formData = $(this).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
        console.log('Update form data:', formData);
        
        $.ajax({
            url: `{{ route("admin.contact-forms.update", ":id") }}`.replace(':id', id),
            type: 'PUT',
            data: formData,
            success: function(res) {
                toastr.success(res.success);
                table.ajax.reload();
                editModal.hide();
            },
            error: function(xhr) {
                console.error('Update errors:', xhr.responseJSON);
                if(xhr.responseJSON && xhr.responseJSON.errors) {
                    console.log('Validation errors details:', xhr.responseJSON.errors);
                    Object.keys(xhr.responseJSON.errors).forEach(key => {
                        console.log(`Field ${key}:`, xhr.responseJSON.errors[key]);
                        toastr.error(`${key}: ${xhr.responseJSON.errors[key][0]}`);
                    });
                } else {
                    console.log('XHR status:', xhr.status, xhr.statusText);
                    console.log('Response text:', xhr.responseText);
                    toastr.error('Failed to update status');
                }
            }
        });
    });

    // Mark as Read
    $(document).on('click', '.mark-read-btn', function() {
        const id = $('#reply-id').val();
        $.post(`{{ route("admin.contact-forms.mark-read", ":id") }}`.replace(':id', id), {_token: '{{ csrf_token() }}'}, res => {
            toastr.success(res.success);
            table.ajax.reload();
        });
    });

    // Delete
    $(document).on('click', '.delete-btn', function() {
        const id = $('#reply-id').val();
        
        Swal.fire({
            title: '<i class="fas fa-exclamation-triangle text-warning"></i> Delete Contact Form?',
            html: `
                <div class="text-left">
                    <p class="mb-3">Are you sure you want to permanently delete this contact form submission?</p>
                    <div class="alert alert-danger mb-3">
                        <i class="fas fa-info-circle"></i> This action cannot be undone!
                    </div>
                    <p class="text-muted small mb-0">This will remove all associated data including the message and contact details.</p>
                </div>
            `,
            icon: false,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash"></i> Yes, Delete',
            cancelButtonText: '<i class="fas fa-times"></i> Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route("admin.contact-forms.destroy", ":id") }}`.replace(':id', id),
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted Successfully!',
                            text: 'The contact form submission has been permanently removed.',
                            confirmButtonColor: '#28a745',
                            timer: 2000,
                            timerProgressBar: true
                        });
                        table.ajax.reload();
                        viewModal.hide();
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Delete Failed',
                            text: 'Unable to delete the contact form. Please try again.',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    });

    // Reply Form
    $('#replyForm').submit(function(e) {
        e.preventDefault();
        const id = $('#reply-id').val();
        const message = $('#reply-message').val();
        if(!message.trim()) { 
            toastr.error('Reply message cannot be empty'); 
            return; 
        }
        
        // Show beautiful success notification
        Swal.fire({
            icon: 'success',
            title: 'Reply Sent Successfully!',
            html: `
                <div class="text-left">
                    <p class="mb-2"><strong>To:</strong> ${$('#viewContactContent').find('p:nth-child(2)').text()}</p>
                    <p class="mb-0"><strong>Message:</strong></p>
                    <p class="text-muted fst-italic">"${message}"</p>
                </div>
            `,
            confirmButtonText: '<i class="fas fa-check"></i> OK',
            confirmButtonColor: '#28a745',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        });
        
        $('#reply-message').val('');
        $.post(`{{ route("admin.contact-forms.mark-read", ":id") }}`.replace(':id', id), {_token: '{{ csrf_token() }}'}, res => table.ajax.reload());
    });
});
</script>
@endpush
