$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    let heroExists = false;
    
    const table = $('#heroTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/admin/about-hero",
            dataSrc: function (json) {
                heroExists = json.recordsTotal > 0;
                updateUIForSingleHero();
                return json.data;
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image_preview', orderable: false, searchable: false, className: 'text-center' },
            { data: 'title', name: 'title' },
            { data: 'status', orderable: false, searchable: false, className: 'text-center', 
                render: data => data ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>' },
            { data: 'action', orderable: false, searchable: false }
        ],
        drawCallback: function() {
            updateUIForSingleHero();
        }
    });
    
    // Function to update UI based on whether a hero exists
    function updateUIForSingleHero() {
        if (heroExists) {
            $('#addNewHeroBtn').addClass('d-none');
            $('.hero-limit-message').removeClass('d-none');
        } else {
            $('#addNewHeroBtn').removeClass('d-none');
            $('.hero-limit-message').addClass('d-none');
        }
    }

    $('#addNewHeroBtn').click(() => {
        resetForm();
        $('#heroModal').modal('show');
    });
    
    // Reset form when modal is closed
    $('#heroModal').on('hidden.bs.modal', function() {
        resetForm();
    });

    $('#heroForm').submit(function(e) {
        e.preventDefault();
        const id = $('#heroId').val();
        const url = id ? `/admin/about-hero/${id}` : "/admin/about-hero";
        const formData = new FormData(this);
        const $submitBtn = $('#saveHeroBtn');
        const originalBtnText = $submitBtn.html();
        
        // Add CSRF token to form data
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        if (id) {
            formData.append('_method', 'PUT');
        } else if (heroExists) {
            toastr.error('Only one hero section can exist. Please edit the existing one.');
            return false;
        }
        
        // Show loading state
        $submitBtn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...'
        );

        // Submit the form via AJAX
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                toastr.success(response.success || 'Operation completed successfully');
                table.ajax.reload(null, false); // Reload table without resetting pagination
                $('#heroModal').modal('hide');
                resetForm();
                heroExists = true;
                updateUIForSingleHero();
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                let errorMessage = 'An error occurred. Please check the form and try again.';
                
                // Handle validation errors
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    if (xhr.responseJSON.error) {
                        // Handle the single hero limit error
                        errorMessage = xhr.responseJSON.error;
                    } else {
                        // Handle form validation errors
                        $('.is-invalid').removeClass('is-invalid');
                        $('.invalid-feedback').text('');
                        
                        if (Object.keys(errors).length > 0) {
                            Object.keys(errors).forEach(field => {
                                const input = $(`#${field}`);
                                const feedback = input.next('.invalid-feedback');
                                input.addClass('is-invalid');
                                feedback.text(errors[field][0]);
                            });
                            return; // Don't show toastr for field validation errors
                        }
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                toastr.error(errorMessage);
            },
            complete: function() {
                // Restore button state
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
    
    // Function to reset form
    function resetForm() {
        const form = $('#heroForm')[0];
        if (form) {
            form.reset();
            $('#heroId').val('');
            $('.img-preview').remove();
            // Clear validation errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            // Reset modal title and button text
            $('#modalTitle').text('Add New Hero');
            $('#saveHeroBtn').text('Save Changes');
        }
    }

        // Edit button click handler
    $(document).on('click', '.editBtn', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalHtml = $btn.html();
        $btn.html('<span class="spinner-border spinner-border-sm"></span>');
        
        $.get(`/admin/about-hero/${id}/edit`)
            .done(function(res) {
                $('#heroId').val(res.id);
                $('#title').val(res.title);
                $('#description').val(res.description);
                $('#content').val(res.content);
                $('#button_text').val(res.button_text || 'Get In Touch');
                $('#button_link').val(res.button_link || 'contact.index');
                $('#video_link').val(res.video_link || '');
                $('#display_order').val(res.display_order || 0);
                $('input[name="status"]').prop('checked', res.is_active == 1);
                
                // Handle image previews
                $('#imagePreview').html(res.image_url ? 
                    `<img src="${res.image_url}" class="img-fluid rounded" style="max-height: 120px;">` : '');
                    
                $('#backgroundImagePreview').html(res.background_image_url ? 
                    `<img src="${res.background_image_url}" class="img-fluid rounded" style="max-height: 120px;">` : '');
                
                $('#modalTitle').text('Edit Hero');
                $('#saveHeroBtn').text('Update Hero');
                $('#heroModal').modal('show');
            })
            .fail(function(xhr) {
                console.error('Error:', xhr);
                toastr.error('Failed to load hero data');
            })
            .always(function() {
                $btn.html(originalHtml);
            });
    });

    // View button click handler
    $(document).on('click', '.viewBtn', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalHtml = $btn.html();
        $btn.html('<span class="spinner-border spinner-border-sm"></span>');
        
        $.get(`/admin/about-hero/${id}`)
            .done(function(res) {
                let html = `
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Title:</strong> ${res.title}</p>
                            <p><strong>Description:</strong> ${res.description}</p>
                            <p><strong>Content:</strong> ${res.content}</p>
                            <p><strong>Button Text:</strong> ${res.button_text || 'Get In Touch'}</p>
                            <p><strong>Button Link:</strong> ${res.button_link || 'contact.index'}</p>
                            <p><strong>Display Order:</strong> ${res.display_order || 0}</p>
                            <p><strong>Status:</strong> ${res.is_active ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-secondary">Inactive</span>'}</p>
                        </div>
                        <div class="col-md-6">
                `;
                
                if (res.image_url) {
                    html += `
                        <div class="mb-3">
                            <strong>Hero Image:</strong><br>
                            <img src="${res.image_url}" class="img-fluid rounded border" style="max-height: 200px;">
                        </div>`;
                }
                
                if (res.background_image_url) {
                    html += `
                        <div class="mb-3">
                            <strong>Background Image:</strong><br>
                            <img src="${res.background_image_url}" class="img-fluid rounded border" style="max-height: 200px;">
                        </div>`;
                }
                
                if (res.video_link) {
                    html += `
                        <div class="mb-3">
                            <strong>Video Link:</strong><br>
                            <a href="${res.video_link}" target="_blank">${res.video_link}</a>
                        </div>`;
                }
                
                html += '</div></div>';
                $('#viewHeroContent').html(html);
                $('#viewModal').modal('show');
            })
            .fail(function(xhr) {
                console.error('Error:', xhr);
                toastr.error('Failed to load hero details');
            })
            .always(function() {
                $btn.html(originalHtml);
            });
    });
    
    // Delete button click handler
    $(document).on('click', '.deleteBtn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: 'This will delete the hero section permanently!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                const $btn = $(this);
                const originalHtml = $btn.html();
                $btn.html('<span class="spinner-border spinner-border-sm"></span>');
                
                $.ajax({
                    url: `/admin/about-hero/${id}`,
                    type: 'POST',
                    data: { 
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        toastr.success(res.success || 'Hero section deleted successfully');
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr);
                        const errorMsg = xhr.responseJSON?.message || 'Failed to delete hero section';
                        toastr.error(errorMsg);
                    },
                    complete: function() {
                        $btn.html(originalHtml);
                    }
                });
            }
        });
    });
});