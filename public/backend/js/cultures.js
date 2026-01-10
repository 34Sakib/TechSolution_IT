$(function() {
    let deleteId = null;
    const cultureModal = new bootstrap.Modal(document.getElementById('cultureModal'));
    const deleteCultureModal = new bootstrap.Modal(document.getElementById('deleteCultureModal'));

    // Initialize DataTable
    let table = $('#cultures-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/cultures",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'icon', name: 'icon'},
            {data: 'title', name: 'title'},
            {data: 'is_active', name: 'is_active'},
            {data: 'order', name: 'order'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    // Reset modal when hidden
    $('#cultureModal').on('hidden.bs.modal', function () {
        $('#cultureForm')[0].reset();
        $('#culture_id').val('');
        $('#cultureModalLabel').text('Add Culture');
    });

    // Handle form submission
    $('#cultureForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
        const url = $(this).attr('action');
        const method = $(this).attr('method');
        
        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function(response) {
                $('#cultureModal').modal('hide');
                table.ajax.reload();
                toastr.success(response.success);
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
                
                for (const field in errors) {
                    const input = $(`#${field}`);
                    input.addClass('is-invalid');
                    input.after(`<div class="invalid-feedback">${errors[field][0]}</div>`);
                }
            }
        });
    });

    // View button click
    $(document).on('click', '.viewBtn', function() {
        let id = $(this).data('id');
        $.get('/admin/cultures/' + id, function(data) {
            // Populate the form
            $('#culture_id').val(data.id);
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#icon').val(data.icon);
            $('#is_active').prop('checked', data.is_active);
            $('#order').val(data.order);
            
            // Make form fields read-only
            $('#cultureForm input, #cultureForm textarea, #cultureForm select').prop('disabled', true);
            
            // Hide submit button for view mode
            $('#cultureForm button[type="submit"]').hide();
            
            // Update modal title
            $('#cultureModalLabel').text('View Culture');
            
            // Show the modal
            cultureModal.show();
        }).fail(function(xhr) {
            console.error('Error fetching culture data:', xhr.responseText);
            toastr.error('Failed to load culture data.');
        });
    });

    // Edit button click
$(document).on('click', '.editBtn', function() {
    let id = $(this).data('id');

    $.get('/admin/cultures/' + id + '/edit', function(data) {

        $('#culture_id').val(data.id);
        $('#title').val(data.title);
        $('#description').val(data.description);
        $('#icon').val(data.icon);
        $('#is_active').prop('checked', data.is_active);
        $('#order').val(data.order);

        $('#cultureForm input, #cultureForm textarea, #cultureForm select').prop('disabled', false);
        $('#cultureForm button[type="submit"]').show();

        $('#cultureForm').attr('action', '/admin/cultures/' + data.id);
        $('input[name="_method"]').remove();
        $('#cultureForm').append('<input type="hidden" name="_method" value="PUT">');

        $('#cultureModalLabel').text('Edit Culture');
        cultureModal.show();
    }).fail(function(xhr) {
        toastr.error('Failed to load culture data.');
    });
});

    // Delete button click
    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        deleteCultureModal.show();
    });

    // Confirm delete
    $('#confirmDeleteBtn').click(function() {
        if (deleteId) {
            $.ajax({
                url: `/admin/cultures/${deleteId}`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'DELETE'
                },
                success: function(response) {
                    toastr.success(response.success);
                    table.ajax.reload();
                    deleteCultureModal.hide();
                },
                error: function(xhr) {
                    console.error('Error deleting culture:', xhr.responseText);
                    toastr.error('Failed to delete culture item.');
                }
            });
        }
    });

    // Reset form when modal is closed
    $('#cultureModal').on('hidden.bs.modal', function() {
        $('#cultureForm')[0].reset();
        $('#culture_id').val('');
        $('#cultureForm input[name="_method"]').remove();
        $('#cultureForm').find('.is-invalid').removeClass('is-invalid');
        $('#cultureForm').find('.invalid-feedback').remove();
        $('input, textarea, select', '#cultureForm').prop('disabled', false);
        $('button[type="submit"]', '#cultureForm').show();
        $('#cultureModalLabel').text('Add Culture');
    });
});