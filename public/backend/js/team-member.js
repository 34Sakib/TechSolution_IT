$(document).ready(function() {
    // Initialize Select2 if you have any select elements
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize modals
    const teamModal = new bootstrap.Modal(document.getElementById('teamMemberModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // Initialize DataTable
    const table = $('#teamMembersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: window.teamMemberConfig.indexUrl,
            type: 'GET',
            error: function(xhr, error, thrown) {
                console.error('DataTables error:', error);
                console.error('Response:', xhr.responseText);
                toastr.error('Error loading team members data. Please try again.');
            }
        },
        columns: [
            { 
                data: 'DT_RowIndex', 
                name: 'DT_RowIndex', 
                orderable: false, 
                searchable: false 
            },
            { 
                data: 'image', 
                name: 'image',
                orderable: false,
                searchable: false
            },
            { 
                data: 'name', 
                name: 'name',
                orderable: true
            },
            { 
                data: 'position', 
                name: 'position',
                orderable: true
            },
            {
                data: 'is_active',
                name: 'is_active',
                orderable: true,
                searchable: false
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                className: 'text-center'
            }
        ],
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        language: {
            processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            search: "_INPUT_",
            searchPlaceholder: "Search...",
            zeroRecords: "No matching records found"
        },
        responsive: true,
        drawCallback: function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        },
        responsive: true,
        drawCallback: function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        },
        initComplete: function() {
            console.log('DataTable initialized successfully');
        }
    });

    // ✅ Add Member
    $('#addTeamMemberBtn').click(() => {
        $('#teamMemberForm')[0].reset();
        $('#formMethod').val('POST');
        $('#teamMemberModalLabel').text('Add New Team Member');
        $('#teamMemberId').val('');
        $('#imagePreview').html('');
        teamModal.show();
    });

    // ✅ Edit Member
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $.get(`${window.teamMemberConfig.editUrl}/${id}/edit`, function (data) {
            $('#teamMemberModalLabel').text('Edit Team Member');
            $('#formMethod').val('PUT');
            $('#teamMemberId').val(data.id);
            $('#name').val(data.name);
            $('#position').val(data.position);
            $('#bio').val(data.bio);
            $('#order').val(data.order);
            $('#linkedin').val(data.linkedin);
            $('#twitter').val(data.twitter);
            $('#facebook').val(data.facebook);
            $('#instagram').val(data.instagram);
            $('#is_active').prop('checked', data.is_active == 1);
            if (data.image) {
                const imageUrl = data.image.startsWith('http') ? data.image : `${window.teamMemberConfig.assetStorageUrl}/${data.image}`;
                $('#imagePreview').html(`<img src="${imageUrl}" class="rounded mt-2" style="width: 200px; height: 200px; object-fit: cover;">`);
            } else {
                $('#imagePreview').html('<div class="text-muted">No image</div>');
            }
            teamModal.show();
        });
    });

    // ✅ Save (Create/Update)
    $('#teamMemberForm').on('submit', function (e) {
        e.preventDefault();
        const method = $('#formMethod').val();
        const id = $('#teamMemberId').val();
        const formData = new FormData(this);
        
        // Explicitly append all form fields
        formData.append('name', $('#name').val());
        formData.append('position', $('#position').val());
        formData.append('bio', $('#bio').val());
        formData.append('order', $('#order').val());
        formData.append('linkedin', $('#linkedin').val());
        formData.append('twitter', $('#twitter').val());
        formData.append('facebook', $('#facebook').val());
        formData.append('instagram', $('#instagram').val());
        formData.append('is_active', $('#is_active').is(':checked') ? 1 : 0);
        
        // Handle file upload
        const fileInput = $('#image')[0];
        if (fileInput.files.length > 0) {
            formData.append('image', fileInput.files[0]);
        }
        
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }

        $.ajax({
            url: method === 'POST' ? window.teamMemberConfig.storeUrl : `${window.teamMemberConfig.editUrl}/${id}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                toastr.success(res.message || 'Saved successfully');
                teamModal.hide();
                table.ajax.reload(null, false);
            },
            error: xhr => toastr.error(xhr.responseJSON?.message || 'Error saving data')
        });
    });

    // ✅ Delete
    let deleteId = null;
    $(document).on('click', '.delete-btn', function () {
        deleteId = $(this).data('id');
        deleteModal.show();
    });

    $('#confirmDelete').click(() => {
        $.ajax({
            url: `${window.teamMemberConfig.editUrl}/${deleteId}`,
            type: 'POST',
            data: { _method: 'DELETE' },
            success: res => {
                toastr.success(res.message || 'Deleted successfully');
                deleteModal.hide();
                table.ajax.reload(null, false);
            },
            error: () => toastr.error('Failed to delete')
        });
    });
});