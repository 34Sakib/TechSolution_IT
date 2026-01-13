$(document).ready(function() {

    // Initialize DataTable
    var dataTable = $('#heroTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: '/admin/hero-sections',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'title', name: 'title' },
            { data: 'description', name: 'description' },
            { data: 'button1_text', name: 'button1_text' },
            { data: 'button2_text', name: 'button2_text' },
            { 
                data: 'video_thumbnail', 
                name: 'video_thumbnail',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data) {
                    return data ? `<img src="/${data}" style="width:50px; height:50px; object-fit:cover;" class="img-thumbnail">` : 'No Thumbnail';
                }
            },
            { 
                data: 'status', 
                name: 'status',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data) {
                    return data == 1 ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-danger">Inactive</span>';
                }
            },
            { 
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    return `
                        <div class="d-flex gap-1 flex-wrap">
                            <button class="btn btn-sm btn-info view-hero" data-id="${row.id}" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning edit-hero" data-id="${row.id}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-hero" data-id="${row.id}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                } 
            }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search hero sections...",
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

    // Show Add Modal
    $('#addHeroBtn').on('click', function() {
        // Check if button is disabled
        if ($(this).prop('disabled')) {
            toastr.warning('A hero section already exists. You can only edit the existing one.');
            return;
        }
        
        $('#heroForm')[0].reset();
        $('#hero_id').val('');
        $('#videoPreview').html('');
        $('#thumbnailPreview').html('');
        $('#heroModalLabel').text('Add Hero Section');
        $('#heroModal').modal('show');
    });

    // Video Preview
    $('#video').on('change', function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#videoPreview').html(`<video src="${e.target.result}" style="width:200px; height:150px; object-fit:cover;" controls></video>`);
            }
            reader.readAsDataURL(file);
        }
    });

    // Thumbnail Preview
    $('#video_thumbnail').on('change', function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#thumbnailPreview').html(`<img src="${e.target.result}" style="width:100px; height:100px; object-fit:cover;">`);
            }
            reader.readAsDataURL(file);
        }
    });

    // Add/Edit Form Submit
    $('#heroForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        var heroId = $('#hero_id').val();
        var url = heroId ? `/admin/hero-sections/${heroId}` : '/admin/hero-sections';
        if(heroId) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $('#heroModal').modal('hide');
                dataTable.ajax.reload();
                toastr.success(response.success);
            },
            error: function(xhr) {
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                    toastr.error(value[0]);
                });
            }
        });
    });

    // View Hero
    $(document).on('click', '.view-hero', function() {
        var id = $(this).data('id');
        $.get(`/admin/hero-sections/${id}/edit`, function(data) {
            var viewModal = `
                <div class="modal fade" id="viewHeroModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">View Hero Section</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Title:</div>
                                    <div class="col-md-8">${data.title}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Description:</div>
                                    <div class="col-md-8">${data.description}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Button 1:</div>
                                    <div class="col-md-8">
                                        <span class="badge bg-light text-dark">${data.button1_text || 'N/A'}</span> - 
                                        ${data.button1_url ? `<a href="${data.button1_url}" target="_blank">${data.button1_url}</a>` : 'N/A'}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Button 2:</div>
                                    <div class="col-md-8">
                                        <span class="badge bg-light text-dark">${data.button2_text || 'N/A'}</span> - 
                                        ${data.button2_url ? `<a href="${data.button2_url}" target="_blank">${data.button2_url}</a>` : 'N/A'}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Status:</div>
                                    <div class="col-md-8">
                                        ${data.status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}
                                    </div>
                                </div>
                                ${data.video ? `
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Video:</div>
                                    <div class="col-md-8">
                                        <video src="/${data.video}" class="img-fluid" style="max-height: 200px;" controls></video>
                                    </div>
                                </div>
                                ` : ''}
                                ${data.video_thumbnail ? `
                                <div class="row mb-3">
                                    <div class="col-md-4 fw-bold">Video Thumbnail:</div>
                                    <div class="col-md-8">
                                        <img src="/${data.video_thumbnail}" class="img-fluid" style="max-height: 200px;">
                                    </div>
                                </div>
                                ` : ''}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>`;

            // Remove existing modal if any
            $('#viewHeroModal').remove();
            $('body').append(viewModal);
            var modal = new bootstrap.Modal(document.getElementById('viewHeroModal'));
            modal.show();
        });
    });

    // Edit Hero
    $(document).on('click', '.edit-hero', function() {
        var id = $(this).data('id');
        $.get(`/admin/hero-sections/${id}/edit`, function(data) {
            $('#hero_id').val(data.id);
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#button1_text').val(data.button1_text);
            $('#button1_url').val(data.button1_url);
            $('#button2_text').val(data.button2_text);
            $('#button2_url').val(data.button2_url);
            $('#status').val(data.status ? 1 : 0);
            $('#videoPreview').html(data.video ? `<video src="/${data.video}" style="width:200px;height:150px;object-fit:cover;" controls></video>` : '');
            $('#thumbnailPreview').html(data.video_thumbnail ? `<img src="/${data.video_thumbnail}" style="width:100px;height:100px;object-fit:cover;">` : '');
            $('#heroModalLabel').text('Edit Hero Section');
            $('#heroModal').modal('show');
        });
    });


    // Delete Hero
    $(document).on('click', '.delete-hero', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if(result.isConfirmed) {
                $.ajax({
                    url: `/admin/hero-sections/${id}`,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        dataTable.ajax.reload();
                        toastr.success(response.success);
                    },
                    error: function() {
                        toastr.error('Something went wrong');
                    }
                });
            }
        });
    });

});