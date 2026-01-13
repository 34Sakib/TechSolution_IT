$(document).ready(function() {
    const viewModal = new bootstrap.Modal(document.getElementById('viewContactModal'));
    const editModal = new bootstrap.Modal(document.getElementById('editContactModal'));

    const table = $('#contactFormsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/admin/contact-forms',
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'full_name', name: 'full_name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'subject', name: 'subject' },
            { data: 'newsletter', name: 'newsletter', render: data => data ? '<span class="badge bg-success badge-status">Yes</span>' : '<span class="badge bg-secondary badge-status">No</span>' },
            { data: 'is_read', name: 'is_read', render: data => data ? '<span class="badge bg-info badge-status">Read</span>' : '<span class="badge bg-warning badge-status">Unread</span>' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search contacts...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });

    // View Contact
    $(document).on('click', '.view-btn', function() {
        const id = $(this).data('id');
        $.get(`/admin/contact-forms/${id}`, res => {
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
        $.get(`/admin/contact-forms/${id}/edit`, res => {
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
            url: `/admin/contact-forms/${id}`,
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
        $.post(`/admin/contact-forms/${id}/mark-read`, {_token: $('meta[name="csrf-token"]').attr('content')}, res => {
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
                    url: `/admin/contact-forms/${id}`,
                    type: 'DELETE',
                    data: {_token: $('meta[name="csrf-token"]').attr('content')},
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
        $.post(`/admin/contact-forms/${id}/mark-read`, {_token: $('meta[name="csrf-token"]').attr('content')}, res => table.ajax.reload());
    });
});