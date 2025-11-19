@extends('backend.layouts.master')

@section('title', 'Benefits Management')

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

    .badge-status {
        font-size: 0.85rem;
        padding: 0.35em 0.6em;
    }

    .modal-header.bg-primary,
    .modal-header.bg-info {
        color: #fff;
    }

    .main-content .content h4 {
        font-weight: 600;
    }

    .action-btns .btn {
        padding: 4px 8px;
        border-radius: 6px;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Benefits Management</h4>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#benefitModal">
                <i class="fas fa-plus"></i> Add Benefit
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="benefits-table" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Icon</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="benefitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="benefitModalLabel">Add Benefit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="benefitForm">
                @csrf
                <input type="hidden" id="benefit_id" name="id">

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
                        <label class="form-label">Icon (Font Awesome class)</label>
                        <input type="text" id="icon" name="icon" class="form-control" placeholder="fas fa-check-circle">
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
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewBenefitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title">Benefit Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p><strong>Title:</strong> <span id="view_title"></span></p>
                <p><strong>Description:</strong> <span id="view_description"></span></p>
                <p><strong>Icon:</strong> <i id="view_icon"></i> <span id="view_icon_text"></span></p>
                <p><strong>Status:</strong> <span id="view_status"></span></p>
                <p><strong>Order:</strong> <span id="view_order"></span></p>
            </div>

        </div>
    </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteBenefitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this benefit? This action cannot be undone.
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
<script>
$(function() {

    let deleteId = null;

    const benefitModal = new bootstrap.Modal(document.getElementById('benefitModal'));
    const viewBenefitModal = new bootstrap.Modal(document.getElementById('viewBenefitModal'));
    const deleteBenefitModal = new bootstrap.Modal(document.getElementById('deleteBenefitModal'));

    let table = $('#benefits-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.benefits.index') }}",
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false},
            { data: 'title'},
            { data: 'icon', render: d => d ? `<i class="${d} fs-4"></i>` : '' },
            { data: 'is_active', render: d => d ? `<span class="badge bg-success badge-status">Active</span>` : `<span class="badge bg-secondary badge-status">Inactive</span>` },
            { data: 'order'},
            { data: 'action', orderable: false, searchable: false },
        ]
    });

    // Reset modal
    $('#benefitModal').on('hidden.bs.modal', function () {
        $('#benefitForm')[0].reset();
        $('#benefit_id').val('');
        $('#benefitModalLabel').text('Add Benefit');
    });

    // Save
    $('#benefitForm').submit(function(e){
        e.preventDefault();

        $.post("{{ route('admin.benefits.store') }}", $(this).serialize(), function(res){
            toastr.success(res.success);
            table.ajax.reload();
            benefitModal.hide();
        }).fail(function(xhr){
            $.each(xhr.responseJSON.errors, (k, v) => toastr.error(v[0]));
        });
    });

    // View
    $(document).on('click', '.viewBtn', function(){
        let id = $(this).data('id');

        $.get(`{{ route('admin.benefits.index') }}/${id}`, function(data){

            $('#view_title').text(data.title);
            $('#view_description').text(data.description || 'N/A');
            $('#view_icon').attr('class', data.icon);
            $('#view_icon_text').text(data.icon || 'N/A');

            $('#view_status').html(
                data.is_active
                ? '<span class="badge bg-success badge-status">Active</span>'
                : '<span class="badge bg-secondary badge-status">Inactive</span>'
            );

            $('#view_order').text(data.order);

            viewBenefitModal.show();
        });
    });

    // Edit
    $(document).on('click', '.editBtn', function(){
        let id = $(this).data('id');

        $.get(`{{ route('admin.benefits.index') }}/${id}`, function(data){

            $('#benefitModalLabel').text('Edit Benefit');

            $('#benefit_id').val(data.id);
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#icon').val(data.icon);
            $('#is_active').prop('checked', data.is_active);
            $('#order').val(data.order);

            benefitModal.show();
        });
    });

    // DELETE (modal confirm)
    $(document).on('click', '.deleteBtn', function(){
        deleteId = $(this).data('id');
        deleteBenefitModal.show();
    });

    $('#confirmDeleteBtn').click(function(){
        $.ajax({
            url: `{{ route('admin.benefits.index') }}/${deleteId}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res){
                toastr.success(res.success);
                table.ajax.reload();
            },
            error: function(){
                toastr.error("Failed to delete item.");
            },
            complete: function(){
                deleteBenefitModal.hide();
                deleteId = null;
            }
        });
    });

});
</script>
@endpush
