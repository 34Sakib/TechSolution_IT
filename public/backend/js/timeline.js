$(function () {
    const timelineModal = new bootstrap.Modal(document.getElementById('timelineEventModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewEventModal'));

    const table = $('#timelineEventsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.timelineConfig.routes.index,
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'year', name: 'year'},
            {data: 'title', name: 'title'},
            {
                data: 'status',
                render: function(data) {
                    return data ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {data: 'action', orderable: false, searchable: false, className: 'text-end'}
        ],
        order: [[1, 'asc']]
    });

    // Open add modal
    $('#addTimelineEventBtn').click(function () {
        $('#timelineEventForm')[0].reset();
        $('#eventId').val('');
        $('#modalTitle').text('Add Timeline Event');
        timelineModal.show();
    });

    // Edit event
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        $.get(`${window.timelineConfig.routes.index}/${id}/edit`, function(response) {
            $('#modalTitle').text('Edit Timeline Event');
            $('#eventId').val(response.id);
            $('#year').val(response.year);
            $('#title').val(response.title);
            $('#description').val(response.description);
            $('#sort_order').val(response.sort_order || 0);
            $('#is_active').prop('checked', response.is_active);
            timelineModal.show();
        }).fail(function() {
            toastr.error('Failed to load event data');
        });
    });

    // View event
    $(document).on('click', '.view-btn', function() {
        const id = $(this).data('id');
        $.get(`${window.timelineConfig.routes.index}/${id}`, function(response) {
            $('#viewYear').text(response.year);
            $('#viewTitle').text(response.title);
            $('#viewDescription').text(response.description || 'N/A');
            $('#viewStatus').text(response.is_active ? 'Active' : 'Inactive')
                .removeClass('bg-success bg-danger')
                .addClass(response.is_active ? 'bg-success' : 'bg-danger');
            
            // Add sort order to view if needed
            if (response.sort_order !== undefined) {
                $('#viewDescription').after(`<p><strong>Sort Order:</strong> ${response.sort_order}</p>`);
            }
            
            viewModal.show();
        }).fail(function() {
            toastr.error('Failed to load event details');
        });
    });

    //Delete event
    // Update the delete button click handler
$(document).on('click', '.delete-btn', function(e) {
    e.preventDefault();
    const id = $(this).data('id');

    Swal.fire({
        title: 'Delete this event?',
        text: 'This action cannot be undone.',
        icon: false,  // This removes the icon
        showCancelButton: true,
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        reverseButtons: true,
        customClass: {
            popup: 'swal2-sm',
            confirmButton: 'btn btn-sm btn-danger',
            cancelButton: 'btn btn-sm btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `${window.timelineConfig.routes.index}/${id}`,
                type: 'DELETE',
                data: {_token: window.timelineConfig.csrf},
                success: function(response) {
                    $('#timelineEventsTable').DataTable().ajax.reload();
                    Swal.fire({
                        title: 'Deleted!',
                        text: response.message || 'Event deleted',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Failed to delete',
                        icon: 'error',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
});


    // Save event
    $('#timelineEventForm').submit(function(e) {
        e.preventDefault();
        const id = $('#eventId').val();
        const url = id ? `${window.timelineConfig.routes.index}/${id}` : window.timelineConfig.routes.store;
        const method = id ? 'PUT' : 'POST';
        const $btn = $(this).find('button[type="submit"]');
        const originalText = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> Saving...');

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(response) {
                timelineModal.hide();
                table.ajax.reload();
                toastr.success(response.message || 'Timeline event saved successfully');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    $.each(errors, function(key, val) {
                        toastr.error(val[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'An error occurred.');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalText);
            }
        });
    });
});