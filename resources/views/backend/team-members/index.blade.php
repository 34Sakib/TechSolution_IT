@extends('backend.layouts.master')

@section('title', 'Team Members')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 40px;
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
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Team Members</h4>
            <button type="button" class="btn btn-primary" id="addTeamMemberBtn">
                <i class="fas fa-plus"></i> Add New Member
            </button>
        </div>

        <!-- DataTable -->
        <div class="card">
            <div class="card-body">
                <table id="teamMembersTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="teamMemberModal" tabindex="-1" aria-labelledby="teamMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="teamMemberModalLabel">Add New Team Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="teamMemberForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="formMethod" value="POST">
                <input type="hidden" id="teamMemberId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required>

                            <label class="mt-3">Position *</label>
                            <input type="text" id="position" name="position" class="form-control" required>

                            <label class="mt-3">Bio</label>
                            <textarea id="bio" name="bio" class="form-control"></textarea>

                            <label class="mt-3">Display Order</label>
                            <input type="number" id="order" name="order" class="form-control" value="0">
                        </div>

                        <div class="col-md-6">
                            <label>Image</label>
                            <input type="file" id="image" name="image" class="form-control">
                            <div id="imagePreview" class="mt-2"></div>

                            <label class="mt-3">Social Links</label>
                            <input type="url" id="linkedin" name="linkedin" class="form-control mb-2" placeholder="LinkedIn">
                            <input type="url" id="twitter" name="twitter" class="form-control mb-2" placeholder="Twitter">
                            <input type="url" id="facebook" name="facebook" class="form-control mb-2" placeholder="Facebook">
                            <input type="url" id="instagram" name="instagram" class="form-control mb-3" placeholder="Instagram">

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5>Confirm Delete</h5></div>
            <div class="modal-body">Are you sure you want to delete this member?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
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
            url: "{{ route('admin.team-members.index') }}",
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
        $.get(`{{ url('admin/team-members') }}/${id}/edit`, function (data) {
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
                const imageUrl = data.image.startsWith('http') ? data.image : `{{ asset('storage') }}/${data.image}`;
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
            url: method === 'POST' ? "{{ route('admin.team-members.store') }}" : `{{ url('admin/team-members') }}/${id}`,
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
            url: `{{ url('admin/team-members') }}/${deleteId}`,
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
</script>
@endpush
