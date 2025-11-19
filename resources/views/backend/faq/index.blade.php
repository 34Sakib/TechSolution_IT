@extends('backend.layouts.master')

@section('title', 'FAQ Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">FAQ Management</h4>
            <button type="button" class="btn btn-primary" id="addFaqBtn">
                <i class="fas fa-plus"></i> Add New FAQ
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="faqsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="faqModalLabel">Add New FAQ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="faqForm">
                @csrf
                <input type="hidden" id="formMethod" value="POST">
                <input type="hidden" id="faq_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="question" class="form-label">Question *</label>
                        <input type="text" class="form-control" id="question" name="question" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="answer" class="form-label">Answer *</label>
                        <textarea class="form-control" id="answer" name="answer" rows="4" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="display_order" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" min="0" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-center">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="status" name="status" value="1" checked>
                                <label class="form-check-label" for="status">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveFaqBtn">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View FAQ Modal -->
<div class="modal fade" id="viewFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title">View FAQ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewFaqContent"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this FAQ? This action cannot be undone.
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
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    const faqModal = new bootstrap.Modal(document.getElementById('faqModal'));
    const viewFaqModal = new bootstrap.Modal(document.getElementById('viewFaqModal'));
    const deleteFaqModal = new bootstrap.Modal(document.getElementById('deleteFaqModal'));
    let deleteId = null;

    const table = $('#faqsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.faqs.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'question', name: 'question'},
            {data: 'display_order', name: 'display_order'},
            {data: 'status', orderable: false, searchable: false, render: data => data ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'},
            {data: 'action', orderable: false, searchable: false}
        ],
        order: [[2, 'asc']],
    });

    // Add FAQ
    $('#addFaqBtn').click(() => {
        $('#faqForm')[0].reset();
        $('#formMethod').val('POST');
        $('#faq_id').val('');
        $('#faqModalLabel').text('Add New FAQ');
        $('#saveFaqBtn').text('Save Changes');
        $('.invalid-feedback').text('');
        faqModal.show();
    });

    // Edit FAQ
    $(document).on('click', '.editBtn', function() {
        const id = $(this).data('id');
        $.get(`/admin/faqs/${id}`, res => {
            $('#faq_id').val(res.id);
            $('#question').val(res.question);
            $('#answer').val(res.answer);
            $('#display_order').val(res.display_order);
            $('#status').prop('checked', res.status == 1);
            $('#formMethod').val('PUT');
            $('#faqModalLabel').text('Edit FAQ');
            $('#saveFaqBtn').text('Update FAQ');
            faqModal.show();
        });
    });

    // View FAQ
    $(document).on('click', '.viewBtn', function() {
        const id = $(this).data('id');
        $.get(`/admin/faqs/${id}`, res => {
            let html = `<p><strong>Question:</strong> ${res.question}</p>
                        <p><strong>Answer:</strong><br>${res.answer.replace(/\n/g,'<br>')}</p>
                        <p><strong>Display Order:</strong> ${res.display_order}</p>
                        <p><strong>Status:</strong> ${res.status ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'}</p>`;
            $('#viewFaqContent').html(html);
            viewFaqModal.show();
        });
    });

    // Delete FAQ
    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        deleteFaqModal.show();
    });

    $('#confirmDeleteBtn').click(function() {
        $.ajax({
            url: `/admin/faqs/${deleteId}`,
            type: 'POST',
            data: {_method: 'DELETE', _token: '{{ csrf_token() }}'},
            success: function(res) {
                toastr.success(res.message);
                table.ajax.reload();
            },
            error: function() {
                toastr.error('Failed to delete FAQ');
            },
            complete: function() {
                deleteFaqModal.hide();
                deleteId = null;
            }
        });
    });

    // Submit Add/Edit form
    $('#faqForm').submit(function(e) {
        e.preventDefault();
        let id = $('#faq_id').val();
        let method = $('#formMethod').val();
        let url = method === 'PUT' ? `/admin/faqs/${id}` : '{{ route("admin.faqs.store") }}';
        let formData = new FormData(this);
        if (method === 'PUT') formData.append('_method','PUT');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if(res.status) {
                    toastr.success(res.message);
                    table.ajax.reload();
                    faqModal.hide();
                } else {
                    toastr.error(res.message);
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(field,msg){
                        $(`#${field}`).addClass('is-invalid').next('.invalid-feedback').text(msg[0]);
                    });
                } else toastr.error('An error occurred');
            }
        });
    });
});
</script>
@endpush
