$(document).ready(function() {
    const serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const iconPickerModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));
    let deleteId = null;
    
    // Enable tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    /* ----------------------------
       ICON PICKER
    ----------------------------*/
    
    // Open icon picker modal
    $('#iconPickerBtn').on('click', function() {
        iconPickerModal.show();
    });

    // Select icon from picker
    $('.icon-option').on('click', function() {
        const iconClass = $(this).data('icon');
        $('#icon').val(iconClass);
        updateIconPreview(iconClass);
        iconPickerModal.hide();
    });

    // Update preview when typing manually
    $('#icon').on('input', function() {
        updateIconPreview($(this).val());
    });

    // Icon preview update function
    function updateIconPreview(iconClass) {
        if (iconClass) {
            $('#iconPreview').html(`<i class="${iconClass} fa-2x"></i> <span class="ms-2">${iconClass}</span>`);
        } else {
            $('#iconPreview').html('<div class="text-muted">No icon selected</div>');
        }
    }

    // DataTable
    const table = $('#servicesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/admin/services',
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'icon_img', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { 
                data: 'description', 
                name: 'description',
                render: data => data ? data.substring(0, 70) + (data.length > 70 ? '...' : '') : ''
            },
            { data: 'is_active', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']],
    });

    // Reset form when modal is closed
    serviceModal._element.addEventListener('hidden.bs.modal', function () {
        document.getElementById('serviceForm').reset();
        $('#formMethod').val('POST');
        $('#serviceId').val('');
        $('#icon').val('');
        updateIconPreview('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    });

    // Add Service
    $('#addServiceBtn').click(() => {
        $('#serviceForm')[0].reset();
        $('#formMethod').val('POST');
        $('#serviceId').val('');
        $('#serviceModalLabel').text('Add New Service');
        $('#iconPreview').html('<div class="text-muted">No icon</div>');
        serviceModal.show();
    });

    // Edit Service
    $(document).on('click', '.edit-service', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalBtn = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>');
        
        // Clear previous errors and reset form
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        $.ajax({
            url: `/admin/services/${id}/edit`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const service = response.data;
                    $('#serviceModalLabel').text('Edit Service');
                    $('#formMethod').val('PUT');
                    $('#serviceId').val(service.id);
                    $('#title').val(service.title);
                    $('#description').val(service.description);
                    $('#is_active').prop('checked', service.is_active);
                    $('#sort_order').val(service.sort_order || 0);
                    
                    // Set the icon and update preview
                    $('#icon').val(service.icon);
                    updateIconPreview(service.icon);
                    
                    serviceModal.show();
                } else {
                    toastr.error(response.message || 'Failed to load service data');
                }
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'An error occurred');
            },
            complete: function() {
                $btn.html(originalBtn);
            }
        });
    });

    // View Service
    $(document).on('click', '.view-service', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalBtn = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: `/admin/services/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const service = response.data;
                    const html = `
                        <p><strong>Title:</strong> ${service.title}</p>
                        <p><strong>Description:</strong> ${service.description || 'N/A'}</p>
                        <p><strong>Icon:</strong> ${service.icon ? `<i class="${service.icon} fa-2x"></i>` : 'No icon'}</p>
                        <p><strong>Status:</strong> <span class="badge ${service.is_active ? 'bg-success' : 'bg-secondary'}">${service.is_active ? 'Active' : 'Inactive'}</span></p>
                    `;
                    $('#viewServiceContent').html(html);
                    viewModal.show();
                } else {
                    toastr.error(response.message || 'Failed to load service details');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                toastr.error('Error loading service details');
            },
            complete: function() {
                $btn.html(originalBtn);
            }
        });
    });

    // Save Service
    $('#serviceForm').submit(function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnText = $submitBtn.html();
        const method = $('#formMethod').val();
        const id = $('#serviceId').val();
        let url = '/admin/services';
        
        if (method === 'PUT' && id) {
            url = `/admin/services/${id}`;
        }
        
        const formData = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            _method: method,
            title: $('#title').val(),
            description: $('#description').val(),
            icon: $('#icon').val(),
            is_active: $('#is_active').is(':checked') ? 1 : 0,
            sort_order: $('#sort_order').val() || 0
        };
        
        // Show loading state
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Service saved successfully');
                    serviceModal.hide();
                    table.ajax.reload(null, false);
                    
                    // Reset form for next use
                    if (method === 'POST') {
                        $form[0].reset();
                        $('#icon').val('');
                        updateIconPreview('');
                    }
                } else {
                    toastr.error(response.message || 'Failed to save service');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    const errors = xhr.responseJSON.errors;
                    for (const [field, messages] of Object.entries(errors)) {
                        const input = $(`#${field}`);
                        input.addClass('is-invalid');
                        input.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    }
                    toastr.error('Please fix the errors in the form');
                } else {
                    console.error('Error:', xhr);
                    toastr.error(xhr.responseJSON?.message || 'An error occurred while saving');
                }
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Delete Service
    $(document).on('click', '.delete-service', function() {
        deleteId = $(this).data('id');
        deleteModal.show();
    });
    
    $('#confirmDelete').click(function() {
        if (!deleteId) return;
        
        const $btn = $(this);
        const originalBtnText = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...');
        
        $.ajax({
            url: `/admin/services/${deleteId}`,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Service deleted successfully');
                    deleteModal.hide();
                    table.ajax.reload(null, false);
                } else {
                    toastr.error(response.message || 'Failed to delete service');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                toastr.error(xhr.responseJSON?.message || 'An error occurred while deleting');
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalBtnText);
                deleteId = null;
            }
        });
    });
});