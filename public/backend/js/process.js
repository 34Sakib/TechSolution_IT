$(function () {

    let deleteId = null;

    const processModal = new bootstrap.Modal(document.getElementById('processModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const iconPickerModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));

    // Enable tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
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
            $('#iconPreview').html(`<i class="${iconClass} fa-2x"></i>`);
        } else {
            $('#iconPreview').html('<div class="text-muted">No icon selected</div>');
        }
    }

    const table = $('#processTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/processes",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {
                data: 'icon', 
                name: 'icon',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return data ? `<i class="${data} fa-2x"></i>` : '';
                }
            },
            {data: 'title', name: 'title'},
            {data: 'step_number', name: 'step_number'},
            {
                data: 'status', 
                name: 'status',
                render: function(data) {
                    return data 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false
            }
        ],
        order: [[3, 'asc']] // Default sort by step_number
    });

    $('#addProcessBtn').click(function () {
        $('#processForm')[0].reset();
        $('#formMethod').val('POST');
        $('#process_id').val('');
        updateIconPreview("");

        $('#processModalLabel').text('Add New Process');
        processModal.show();
    });

    $(document).on('click', '.editBtn', function () {
        const id = $(this).data('id');

        $.get(`/admin/processes/${id}`, function (res) {
            $('#processModalLabel').text("Edit Process");
            $('#formMethod').val('PUT');
            $('#process_id').val(res.id);

            $('#title').val(res.title);
            $('#step_number').val(res.step_number);
            $('#description').val(res.description);
            $('#status').prop('checked', res.status == 1);

            $('#icon').val(res.icon);
            updateIconPreview(res.icon);

            processModal.show();
        });
    });

    $(document).on('click', '.viewBtn', function () {
        const id = $(this).data('id');

        $.get(`/admin/processes/${id}`, function (res) {
            $('#viewContent').html(`
                <div class="text-center mb-4">
                    <i class="${res.icon} fa-3x"></i>
                </div>

                <p><strong>Title:</strong> ${res.title}</p>
                <p><strong>Step Number:</strong> ${res.step_number}</p>
                
                <p><strong>Status:</strong> 
                    <span class="badge ${res.status ? 'bg-success' : 'bg-danger'}">
                        ${res.status ? 'Active' : 'Inactive'}
                    </span>
                </p>

                <p><strong>Description:</strong></p>
                <div class="p-3 bg-light border rounded">${res.description}</div>
            `);

            viewModal.show();
        });
    });

    $(document).on('click', '.deleteBtn', function () {
        deleteId = $(this).data('id');
        deleteModal.show();
    });

    $('#confirmDelete').click(() => {
        $.ajax({
            url: `/admin/processes/${deleteId}`,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: "DELETE",
            },
            success: res => {
                deleteModal.hide();
                toastr.success(res.message);
                table.ajax.reload();
            }
        });
    });

    $('#processForm').submit(function (e) {
        e.preventDefault();

        let id = $('#process_id').val();
        let method = $('#formMethod').val();
        let url = method === "PUT" 
            ? `/admin/processes/${id}`
            : "/admin/processes";

        // Create FormData object
        let formData = new FormData(this);
        
        // Add the _method field for Laravel to handle PUT/PATCH/DELETE requests
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }

        // Add CSRF token
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        // Add status value (since checkbox might not be included if unchecked)
        formData.set('status', $('#status').is(':checked') ? 1 : 0);

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.status === 0) {
                    // Show validation errors if any
                    if (res.errors) {
                        let errorMessage = '';
                        Object.keys(res.errors).forEach(key => {
                            errorMessage += res.errors[key][0] + '\n';
                        });
                        toastr.error(errorMessage);
                    } else {
                        toastr.error(res.message || "An error occurred");
                    }
                } else {
                    processModal.hide();
                    toastr.success(res.message);
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                // Handle 422 validation errors
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    for (let field in errors) {
                        errorMessage += errors[field][0] + '\n';
                    }
                    toastr.error(errorMessage);
                } else {
                    toastr.error("An error occurred while processing your request");
                }
            }
        });
    });

});