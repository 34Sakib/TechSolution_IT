@extends('backend.layouts.master')

@section('title', 'Culture Management')

@push('styles')
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        margin-left: -50%;
        margin-top: -25px;
        padding-top: 20px;
        text-align: center;
        font-size: 1.2em;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Culture Management</h4>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cultureModal">
                <i class="fas fa-plus"></i> Add Culture
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="cultures-table" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="cultureModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="cultureModalLabel">Add Culture</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="cultureForm" action="{{ route('admin.cultures.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="culture_id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon Class (e.g., fas fa-heart)</label>
                        <input type="text" class="form-control" id="icon" name="icon" placeholder="Enter icon class (e.g., fas fa-heart)">
                        <small class="text-muted">Example: fas fa-heart, far fa-star, etc.</small>
                    </div>

                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" id="order" name="order" class="form-control" value="0">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCultureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this culture item? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(function() {
    let deleteId = null;
    const cultureModal = new bootstrap.Modal(document.getElementById('cultureModal'));
    const deleteCultureModal = new bootstrap.Modal(document.getElementById('deleteCultureModal'));

    // Initialize DataTable
    let table = $('#cultures-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.cultures.index') }}",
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
        
        const formData = $(this).serialize();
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
        $.get('{{ route('admin.cultures.show', '') }}/' + id, function(data) {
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
                url: `{{ route('admin.cultures.destroy', '') }}/${deleteId}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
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
</script>
@endpush