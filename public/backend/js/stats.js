$(document).ready(function () {
    // Initialize modals
    const statModal = new bootstrap.Modal(document.getElementById('statModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewStatModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    let deleteId = null;

    // Set up CSRF token for AJAX requests
    $.ajaxSetup({ 
        headers: { 
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        } 
    });

    // Initialize DataTable
    const table = $('#statsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: window.statsDataTableUrl,
            type: 'GET'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'icon_display', name: 'icon', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'count', name: 'count' },
            { data: 'sort_order', name: 'sort_order' },
            { 
                data: 'is_active', 
                name: 'is_active',
                render: function(data, type, row) {
                    return data ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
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
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-info view-stat" data-id="${row.id}" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-primary edit-stat" data-id="${row.id}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger delete-stat" data-id="${row.id}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>`;
                }
            }
        ],
        order: [[4, 'asc']], // Default sort by sort_order
        responsive: true,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: 'No data available in table',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            infoFiltered: '(filtered from _MAX_ total entries)',
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            zeroRecords: 'No matching records found'
        },
        drawCallback: function() {
            // Re-initialize tooltips after each table draw
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Add New Stat Button
    $('#addStatBtn').click(function() {
        $('#statForm')[0].reset();
        $('#formMethod').val('POST');
        $('#stat_id').val('');
        $('#statModalLabel').text('Add New Stat');
        statModal.show();
    });

    // Edit Stat
    $(document).on('click', '.edit-stat', function () {
        const id = $(this).data('id');
        $.get(`/admin/stats/${id}/edit`, res => {
            if (res.success) {
                const s = res.data;
                $('#formMethod').val('PUT');
                $('#stat_id').val(s.id);
                $('#title').val(s.title);
                $('#icon').val(s.icon);
                $('#count').val(s.count);
                $('#sort_order').val(s.sort_order);
                $('#is_active').prop('checked', s.is_active);
                $('#statModalLabel').text('Edit Stat');
                statModal.show();
            } else toastr.error('Failed to load data');
        });
    });

    // Save Stat
    $('#statForm').submit(function (e) {
        e.preventDefault();
        const method = $('#formMethod').val();
        const id = $('#stat_id').val();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();

        // Show loading state
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

        // Get form data
        const formData = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            title: $('#title').val(),
            icon: $('#icon').val(),
            count: $('#count').val(),
            sort_order: $('#sort_order').val(),
            is_active: $('#is_active').is(':checked') ? 1 : 0
        };

        // Set the request type and URL
        const requestType = method === 'PUT' ? 'PUT' : 'POST';
        const url = method === 'PUT' ? `/admin/stats/${id}` : window.statsStoreUrl;

        $.ajax({
            url: url,
            type: requestType,
            data: formData,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message);
                    statModal.hide();
                    table.ajax.reload(null, false);
                } else {
                    toastr.error(res.message || 'An error occurred');
                }
            },
            error: function (xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    Object.values(errors).forEach(error => {
                        toastr.error(error[0]);
                    });
                } else {
                    const errorMsg = xhr.responseJSON?.message || 'An error occurred while saving';
                    toastr.error(errorMsg);
                    console.error('Error details:', xhr.responseJSON);
                }
            },
            complete: function () {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // View Stat Modal
    $(document).on('click', '.view-stat', function () {
        const id = $(this).data('id');
        $.get(`/admin/stats/${id}`, res => {
            if (res.success) {
                const s = res.data;
                const html = `
                    <p><strong>Title:</strong> ${s.title}</p>
                    <p><strong>Icon:</strong> ${s.icon ? '<i class="' + s.icon + '"></i> ' + s.icon : 'N/A'}</p>
                    <p><strong>Count:</strong> ${s.count}</p>
                    <p><strong>Order:</strong> ${s.sort_order}</p>
                    <p><strong>Status:</strong> ${s.is_active ? 'Active' : 'Inactive'}</p>
                `;
                $('#viewStatContent').html(html);
                viewModal.show();
            } else toastr.error('Failed to load stat');
        });
    });

    // Delete Stat
    $(document).on('click', '.delete-stat', function () {
        deleteId = $(this).data('id');
        deleteModal.show();
    });

    $('#confirmDelete').click(() => {
        $.ajax({
            url: `/admin/stats/${deleteId}`,
            type: 'POST',
            data: { _method: 'DELETE' },
            success: res => {
                toastr.success(res.message);
                deleteModal.hide();
                table.ajax.reload(null, false);
            },
            error: () => toastr.error('Delete failed')
        });
    });
});