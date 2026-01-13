$(document).ready(function() {
    const mapModal = new bootstrap.Modal(document.getElementById('mapSectionModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    let isEditing = false;
    let currentId = null;

    const table = $('#mapSectionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/admin/map-sections',
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'title', name: 'title'},
            {data: 'address', name: 'address'},
            {data: 'coordinates', name: 'coordinates', orderable: false, searchable: false},
            {data: 'status', name: 'is_active', orderable: false, searchable: false, render: data => data ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'},
            {data: 'sort_order', name: 'sort_order', className: 'text-center'},
            {data: 'action', orderable: false, searchable: false, className: 'text-center'},
        ],
        order: [[1, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search map sections...",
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

    $('#addMapSectionBtn').click(() => {
        isEditing = false;
        currentId = null;
        $('#mapSectionForm')[0].reset();
        $('#mapSectionModalLabel').text('Add Map Section');
        $('#submitBtn').html('<i class="fas fa-save me-2"></i>Save');
        mapModal.show();
    });

    $('#mapSectionForm').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const url = isEditing ? `/admin/map-sections/${currentId}` : '/admin/map-sections';
        
        // Always use POST with _method override for FormData compatibility
        if(isEditing) {
            formData.append('_method', 'PUT');
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...'),
            success: (res) => {
                mapModal.hide();
                table.ajax.reload();
                toastr.success(res.success);
            },
            error: function(xhr){
                if(xhr.status===422){
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                    const errors = xhr.responseJSON.errors;
                    $.each(errors,function(k,msg){
                        $(`[name="${k}"]`).addClass('is-invalid').after(`<div class="invalid-feedback">${msg[0]}</div>`);
                    });
                } else toastr.error('Something went wrong.');
            },
            complete: () => $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save')
        });
    });

    $(document).on('click','.edit-btn', function(){
        isEditing = true;
        currentId = $(this).data('id');
        $('#mapSectionModalLabel').text('Edit Map Section');
        $('#submitBtn').html('<i class="fas fa-save me-2"></i>Update');
        $.get(`/admin/map-sections/${currentId}/edit`, res => {
            const data = res.data || {};
            $('#title').val(data.title || '');
            $('#description').val(data.description || '');
            $('#address').val(data.address || '');
            $('#city').val(data.city || '');
            $('#state').val(data.state || '');
            $('#postal_code').val(data.postal_code || '');
            $('#country').val(data.country || '');
            $('#latitude').val(data.latitude || '');
            $('#longitude').val(data.longitude || '');
            $('#map_embed_url').val(data.map_embed_url || '');
            $('#directions_url').val(data.directions_url || '');
            $('#street_view_url').val(data.street_view_url || '');
            $('#sort_order').val(data.sort_order || 0);
            $('#is_active').prop('checked', data.is_active || false);
            $('#map_section_id').val(currentId);
            mapModal.show();
        });
    });

    $(document).on('click','.view-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/map-sections/${id}`, res => {
            const data = res.data || {};
            let html = `<div class="row">
                <div class="col-md-6"><h6 class="text-muted">Info</h6>
                    <p><strong>Title:</strong> ${data.title || 'N/A'}</p>
                    <p><strong>Description:</strong> ${data.description || 'N/A'}</p>
                    <p><strong>Status:</strong> ${data.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}</p>
                    <p><strong>Sort Order:</strong> ${data.sort_order || 0}</p>
                </div>
                <div class="col-md-6"><h6 class="text-muted">Address</h6>
                    <p><strong>Street:</strong> ${data.address || 'N/A'}</p>
                    <p><strong>City:</strong> ${data.city || 'N/A'}</p>
                    <p><strong>State:</strong> ${data.state || 'N/A'}</p>
                    <p><strong>Postal Code:</strong> ${data.postal_code || 'N/A'}</p>
                    <p><strong>Country:</strong> ${data.country || 'N/A'}</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6"><h6 class="text-muted">Coordinates</h6>
                    <p><strong>Latitude:</strong> ${data.latitude || 'N/A'}</p>
                    <p><strong>Longitude:</strong> ${data.longitude || 'N/A'}</p>
                </div>
                <div class="col-md-6"><h6 class="text-muted">Map URLs</h6>
                    <p><strong>Embed:</strong> ${data.map_embed_url ? `<a href="${data.map_embed_url}" target="_blank">View</a>`:'N/A'}</p>
                    <p><strong>Directions:</strong> ${data.directions_url ? `<a href="${data.directions_url}" target="_blank">Get Directions</a>`:'N/A'}</p>
                    <p><strong>Street View:</strong> ${data.street_view_url ? `<a href="${data.street_view_url}" target="_blank">View</a>`:'N/A'}</p>
                </div>
            </div>`;
            $('#viewContent').html(html);
            viewModal.show();
        });
    });

    $(document).on('click','.delete-btn', function(){
        const id = $(this).data('id');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Show the delete confirmation modal
        deleteModal.show();
        
        // Handle the confirm delete button click
        $('#confirmDeleteBtn').off('click').on('click', function() {
            $.ajax({
                url: `/admin/map-sections/${id}`,
                type: 'DELETE',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                beforeSend: function() {
                    $('#confirmDeleteBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Deleting...');
                },
                success: function(res){ 
                    deleteModal.hide();
                    table.ajax.reload(); 
                    toastr.success(res.success); 
                },
                error: function(){ 
                    deleteModal.hide();
                    toastr.error('Failed to delete map section.'); 
                },
                complete: function() {
                    $('#confirmDeleteBtn').prop('disabled', false).html('<i class="fas fa-trash me-2"></i>Delete');
                }
            });
        });
    });
});