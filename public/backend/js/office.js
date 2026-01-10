let deleteId = null; // Declare deleteId in the global scope

$(document).ready(function() {
    const formModal = new bootstrap.Modal(document.getElementById('formModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // Datatable
    var table = $('#office-hours-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/admin/office-hours",
            type: 'GET'
        },
        columns: [
            {
                data: null,
                name: 'index',
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'day', name: 'day' },
            { 
                data: 'formatted_hours', 
                name: 'formatted_hours',
                orderable: false, 
                searchable: false 
            },
            { 
                data: 'is_active', 
                name: 'is_active', 
                orderable: false, 
                searchable: false,
                render: function(data, type, row) {
                    return data ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                }
            },
            { data: 'order', name: 'order' },
            { 
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    return data; // Return the HTML as is from the server
                }
            }
        ],
        order: [[4, "asc"]],
        error: function(xhr, error, thrown) {
            console.error('DataTables error:', xhr, error, thrown);
            toastr.error('An error occurred while loading the data.');
        }
    });

    // Add
    $('#addBtn').click(function() {
        $('#officeForm')[0].reset();
        $('#officeHourId').val('');
        $('#formTitle').text('Add Office Hours');
        $('#saveBtn').text('Save');
        formModal.show();
    });

    // View
    $(document).on('click', '.viewBtn', function () {
        const id = $(this).data('id');
        $.ajax({
            url: "/admin/office-hours/" + id,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.officeHour) {
                    const data = response.officeHour;
                    $("#viewContent").html(`
                        <p><strong>Day:</strong> ${data.day || '—'}</p>
                        <p><strong>Hours:</strong> ${response.formatted_hours || '—'}</p>
                        <p><strong>Time Zone:</strong> ${data.time_zone || '—'}</p>
                        <p><strong>Order:</strong> ${data.order || '—'}</p>
                        <p><strong>Status:</strong> ${data.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}</p>
                    `);
                    viewModal.show();
                } else {
                    toastr.error('Invalid response format from server');
                }
            },
            error: function(xhr) { 
                console.error('Error loading office hour:', xhr);
                toastr.error(xhr.responseJSON?.message || 'Failed to load office hour details');
            }
        });
    });

    // Edit
    $(document).on('click', '.editBtn', function () {
        const id = $(this).data('id');
        const $editBtn = $(this);
        const originalBtnText = $editBtn.html();
        $editBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        
        $.ajax({
            url: `/admin/office-hours/${id}/edit`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.officeHour) {
                    const data = response.officeHour;
                    console.log('Edit data:', data);
                    
                    // Populate the form
                    $('#formTitle').text('Edit Office Hours');
                    $('#saveBtn').text('Update');
                    $('#officeHourId').val(data.id);
                    $('#day').val(data.day);
                    $('#opening_time').val(data.opening_time || '');
                    $('#closing_time').val(data.closing_time || '');
                    $('#time_zone').val(data.time_zone || 'Asia/Dhaka');
                    $('#order').val(data.order || '');
                    $('#is_closed').prop('checked', data.is_closed);
                    $('#is_active').prop('checked', data.is_active);
                    
                    // Show the modal
                    formModal.show();
                } else {
                    toastr.error('Invalid office hour data received');
                }
            },
            error: function(xhr) {
                console.error('Error loading office hour for edit:', xhr);
                toastr.error(xhr.responseJSON?.message || 'Failed to load office hour for editing');
            },
            complete: function() {
                $editBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Save/Update
    $('#officeForm').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const id = $('#officeHourId').val();
        const isEdit = !!id;
        const url = isEdit ? `/admin/office-hours/${id}` : '/admin/office-hours';
        
        // Get form data
        const formData = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            _method: isEdit ? 'PUT' : 'POST',
            id: id || '',
            day: $('#day').val(),
            opening_time: $('#opening_time').val(),
            closing_time: $('#closing_time').val(),
            time_zone: $('#time_zone').val(),
            order: $('#order').val(),
            is_closed: $('#is_closed').is(':checked') ? 1 : 0,
            is_active: $('#is_active').is(':checked') ? 1 : 0
        };

        // Show loading state
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnText = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ' + (isEdit ? 'Updating...' : 'Saving...'));

        // For debugging
        console.log('Submitting form:', formData);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log('Success response:', response);
                toastr.success(response.message || (isEdit ? 'Office hour updated successfully' : 'Office hour created successfully'));
                
                // Reload the table
                table.ajax.reload(null, false);
                
                // Hide modal and reset form
                formModal.hide();
                $form[0].reset();
                $('#officeHourId').val('');
            },
            error: function(xhr, status, error) {
                console.error('Error:', xhr);
                
                if (xhr.status === 422) {
                    // Handle validation errors
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        toastr.error(errors[field][0]);
                    }
                } else {
                    toastr.error(xhr.responseJSON?.message || (isEdit ? 'Failed to update office hour' : 'Failed to create office hour'));
                }
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
    // Delete button click handler
    $(document).on('click', '.deleteBtn', function() { 
        deleteId = $(this).data('id'); 
        deleteModal.show(); 
    });
    
    // Confirm delete button click handler
    $('#confirmDeleteBtn').click(function(){
        if (!deleteId) {
            toastr.error('No office hour selected for deletion');
            return;
        }

        const $deleteBtn = $(this);
        const originalBtnText = $deleteBtn.html();
        $deleteBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...');
        
        $.ajax({
            url: "/admin/office-hours/" + deleteId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Office hour deleted successfully');
                    table.ajax.reload(null, false);
                } else {
                    toastr.error(response.message || 'Failed to delete office hour');
                }
            },
            error: function(xhr) {
                console.error('Delete error:', xhr);
                toastr.error(xhr.responseJSON?.message || 'An error occurred while deleting the office hour');
            },
            complete: function() {
                $deleteBtn.prop('disabled', false).html(originalBtnText);
                deleteModal.hide();
            }
        });
    });
});