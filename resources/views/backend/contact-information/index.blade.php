@extends('backend.layouts.master')

@section('title', 'Contact Information Management')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Contact Information Management</h4>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="contactInfoTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Link</th>
                            <th>Icon</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- CREATE MODAL --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title">Add Contact Information</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="createForm">
        <div class="modal-body">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-control" required>
                        @foreach(\App\Models\ContactInformation::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Value *</label>
                    <input type="text" name="value" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Icon (optional)</label>
                    <input type="text" name="icon" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link (optional)</label>
                    <input type="url" name="link" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" value="0" min="0" class="form-control">
                </div>
                <div class="col-md-3 mt-4 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="create_is_active" checked value="1">
                        <label class="form-check-label" for="create_is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="saveCreate">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title">Edit Contact Information</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editForm">
        <div class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit_id">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Type *</label>
                    <select name="type" id="edit_type" class="form-control" required>
                        @foreach(\App\Models\ContactInformation::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Value *</label>
                    <input type="text" name="value" id="edit_value" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Icon (optional)</label>
                    <input type="text" name="icon" id="edit_icon" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link (optional)</label>
                    <input type="url" name="link" id="edit_link" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" id="edit_order" min="0" class="form-control">
                </div>
                <div class="col-md-3 mt-4 d-flex align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                        <label class="form-check-label" for="edit_is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="saveEdit">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- VIEW MODAL --}}
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <h5 class="modal-title">Contact Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewContent"></div>
    </div>
  </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p>Are you sure you want to delete this contact information? This action cannot be undone.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    const createModal = new bootstrap.Modal(document.getElementById('createModal'));
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    let deleteUrl = "";

    // Initialize DataTable
    let table = $('#contactInfoTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.contact-information.index') }}",
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'type' },
            { data: 'value' },
            { data: 'link', render: data => data ? `<a href="${data}" target="_blank">${data.length > 30 ? data.substring(0,30)+'...' : data}</a>` : 'N/A' },
            { data: 'icon', render: data => data ? `<i class="${data}"></i> ${data}` : 'N/A' },
            { data: 'status', orderable: false, searchable: false,
              render: data => data == 1 ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'
            },
            { data: 'action', orderable: false, searchable: false },
        ],
        order: [[0,'asc']],
    });

    // CREATE
    $("#createForm").submit(function(e){
        e.preventDefault();
        let $form = $(this);
        let $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');
        $.ajax({
            url: "{{ route('admin.contact-information.store') }}",
            method: "POST",
            data: $form.serialize(),
            success: function(res){
                toastr.success(res.message);
                $form[0].reset();
                $('#create_is_active').prop('checked', true);
                createModal.hide();
                table.ajax.reload();
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Error occurred');
            },
            complete: function(){ $btn.prop('disabled', false).text('Save'); }
        });
    });

    // LOAD EDIT DATA
    $(document).on('click','.edit-btn',function(){
        let url = $(this).data('url');
        $.get(url,function(data){
            $("#edit_id").val(data.id);
            $("#edit_type").val(data.type);
            $("#edit_value").val(data.value);
            $("#edit_icon").val(data.icon);
            $("#edit_link").val(data.link);
            $("#edit_order").val(data.order);
            $("#edit_is_active").prop('checked', data.is_active == 1);
            editModal.show();
        });
    });

    // UPDATE
    $("#editForm").submit(function(e){
        e.preventDefault();
        let id = $("#edit_id").val();
        let url = "/admin/contact-information/"+id;
        let $form = $(this);
        let $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true).text('Updating...');
        $.ajax({
            url: url,
            method: "POST",
            data: $form.serialize(),
            success: function(res){
                toastr.success(res.message);
                editModal.hide();
                table.ajax.reload();
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Error occurred');
            },
            complete: function(){ $btn.prop('disabled', false).text('Update'); }
        });
    });

    // VIEW
    $(document).on('click','.view-btn',function(){
        let url = $(this).data('url');
        $.get(url,function(d){
            $("#viewContent").html(`
                <p><strong>Type:</strong> ${d.type}</p>
                <p><strong>Value:</strong> ${d.value}</p>
                <p><strong>Link:</strong> ${d.link ? `<a href="${d.link}" target="_blank">${d.link}</a>` : 'N/A'}</p>
                <p><strong>Icon:</strong> ${d.icon ? `<i class="${d.icon}"></i> (${d.icon})` : 'N/A'}</p>
                <p><strong>Order:</strong> ${d.order}</p>
                <p><strong>Status:</strong> ${d.is_active ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'}</p>
            `);
            viewModal.show();
        });
    });

    // DELETE
    $(document).on('click','.delete-btn',function(){
        deleteUrl = $(this).data('url');
        deleteModal.show();
    });

    $("#confirmDelete").click(function(){
        $.ajax({
            url: deleteUrl,
            method: "DELETE",
            data: {_token: "{{ csrf_token() }}"},
            success: function(res){
                toastr.success(res.message);
                deleteModal.hide();
                table.ajax.reload();
            },
            error: function(){ toastr.error('Delete failed'); }
        });
    });

});
</script>
@endpush
