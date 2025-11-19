@extends('backend.layouts.master')

@section('title', 'Service Details')

@push('styles')
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background:#0d6efd;
        border-color:#0d6efd;
        color:#fff;
    }
    .select2-selection__choice__remove {
        color:#fff !important;
        margin-right:5px;
    }
    #imagePreview img {
        max-height:150px;
        border-radius:5px;
    }
</style>
@endpush


@section('content')
<div class="main-content">

    <div class="content">

        <div class="d-flex justify-content-between mb-4">
            <h4 class="fw-bold">Service Details</h4>
            <button class="btn btn-primary" id="addBtn">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <!-- TABLE -->
        <div class="card">
            <div class="card-body">
                <table id="serviceDetailTable" class="table table-bordered table-striped w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>



// Create/Edit Modal
<div class="modal fade" id="serviceDetailModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="serviceDetailForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="id" name="id">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">Add Service Detail</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Service *</label>
                            <select name="service_id" id="service_id" class="form-select" required>
                                <option value="">Select Service</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->title }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Required.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                            <div class="invalid-feedback">Required.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug *</label>
                            <div class="input-group">
                                <input type="text" id="slug" name="slug" class="form-control" required>
                                <button class="btn btn-outline-secondary" id="generateSlug" type="button">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">Required.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Display Order</label>
                            <input type="number" id="display_order" name="display_order" class="form-control" value="0">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Short Description</label>
                            <textarea id="short_description" name="short_description" class="form-control"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description *</label>
                            <textarea id="description" name="description" class="form-control" rows="6" required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Featured Image</label>
                            <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*">
                            <small class="text-muted">800x600 recommended</small>
                            <div class="mt-2" id="imagePreview"></div>
                        </div>

                        <div class="col-md-6 mt-4">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Features</label>
                            <select id="features" name="features[]" class="form-select select2" multiple></select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Technologies</label>
                            <select id="technologies" name="technologies[]" class="form-select select2" multiple></select>
                        </div>

                        <div class="col-12">
                            <hr><h5>SEO Settings</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" rows="2" class="form-control"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" id="meta_keywords" name="meta_keywords" class="form-control">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>



// View Modal
<div class="modal fade" id="viewModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5>Service Detail</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
        </div>
    </div>
</div>



// Delete Modal
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-danger">Delete Confirm</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to delete <b id="deleteServiceName"></b> ?</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection



@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTable -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<script>
$(function() {

    // DataTable Init
    let table = $('#serviceDetailTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.service-details.data') }}",
        order: [[4, 'asc']],
        columns: [
            {data:'DT_RowIndex', orderable:false, searchable:false},
            {data:'service_name'},
            {data:'title'},
            {data:'is_active'},
            {data:'display_order'},
            {data:'action', orderable:false, searchable:false},
        ]
    });


    // Select2
    $('.select2').select2({
        tags: true,
        tokenSeparators: [',']
    });


    // CKEditor Init
    let editor;

    function loadEditor() {
        if (editor) {
            editor.destroy().then(() => createEditor());
        } else {
            createEditor();
        }
    }

    function createEditor() {
        ClassicEditor.create(document.querySelector('#description'), {
            toolbar: ['heading', '|', 'bold','italic','link','bulletedList','numberedList','undo','redo']
        }).then(ed => editor = ed);
    }


    // Add Button
    $('#addBtn').click(() => {
        $('#serviceDetailForm')[0].reset();
        $('#id').val('');
        $('#modalTitle').text('Add Service Detail');
        $('#imagePreview').html('');
        $('.select2').val(null).trigger("change");

        loadEditor();
        new bootstrap.Modal('#serviceDetailModal').show();
    });


    // Image Preview
    $('#featured_image').change(function() {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => $('#imagePreview').html(`<img src="${e.target.result}">`);
        reader.readAsDataURL(file);
    });


    // Generate Slug
    $('#generateSlug').click(function() {
        $.post("{{ route('admin.service-details.generate-slug') }}",
        {
            title: $('#title').val(),
            _token: '{{ csrf_token() }}'
        },
        res => $('#slug').val(res.slug));
    });


    // Save Form
    $('#serviceDetailForm').submit(function(e) {
        e.preventDefault();

        if (editor) editor.updateSourceElement();

        const id = $('#id').val();
        const url = id ? `/admin/service-details/${id}` : `/admin/service-details`;
        const formData = new FormData(this);

        if (id) formData.append('_method', 'PUT');

        $('#saveBtn').html(`<span class="spinner-border spinner-border-sm"></span> Saving...`).prop('disabled', true);

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData:false,
            contentType:false,
            success: res => {
                toastr.success(res.message);
                $('#serviceDetailModal').modal('hide');
                table.ajax.reload();
            },
            error: err => toastr.error("Fix form errors!"),
            complete: () => $('#saveBtn').html("Save").prop('disabled', false)
        });
    });


    // Edit
    $(document).on('click', '.editBtn', function() {

        $.get(`/admin/service-details/${$(this).data('id')}/edit`, res => {

            const d = res.data;

            $('#id').val(d.id);
            $('#service_id').val(d.service_id);
            $('#title').val(d.title);
            $('#slug').val(d.slug);
            $('#short_description').val(d.short_description);
            $('#display_order').val(d.display_order);
            $('#is_active').prop('checked', d.is_active);

            $('#meta_title').val(d.meta_title);
            $('#meta_description').val(d.meta_description);
            $('#meta_keywords').val(d.meta_keywords);

            $('#features').val(d.features).trigger('change');
            $('#technologies').val(d.technologies).trigger('change');

            if (d.featured_image) {
                $('#imagePreview').html(`<img src="/${d.featured_image}">`);
            } else $('#imagePreview').html('');

            loadEditor();
            editor.setData(d.description);

            $('#modalTitle').text("Edit Service Detail");
            new bootstrap.Modal('#serviceDetailModal').show();
        });
    });


    // View
    $(document).on('click', '.viewBtn', function() {

        $.get(`/admin/service-details/${$(this).data('id')}`, res => {

            const d = res.data;

            let html = `
                <div class="row g-3">
                    <div class="col-md-6">
                        <p><b>Service:</b> ${d.service?.title}</p>
                        <p><b>Title:</b> ${d.title}</p>
                        <p><b>Slug:</b> ${d.slug}</p>
                        <p><b>Status:</b> <span class="badge ${d.is_active ? 'bg-success' : 'bg-danger'}">${d.is_active ? 'Active' : 'Inactive'}</span></p>
                        <p><b>Order:</b> ${d.display_order}</p>
                    </div>

                    <div class="col-md-6 text-center">
                        ${d.featured_image ? `<img src="/${d.featured_image}" class="img-fluid rounded" style="max-height:200px">` : ''}
                    </div>

                    <div class="col-12">
                        <h6>Short Description</h6>
                        <p>${d.short_description ?? ''}</p>

                        <h6>Description</h6>
                        <div class="border p-3">${d.description}</div>

                        <h6 class="mt-3">Features</h6>
                        <ul>${d.features?.map(f => `<li>${f}</li>`).join('')}</ul>

                        <h6 class="mt-3">Technologies</h6>
                        <p>${d.technologies?.map(t => `<span class="badge bg-primary">${t}</span>`).join(' ')}</p>

                        <h6 class="mt-3">SEO</h6>
                        <p><b>Meta Title:</b> ${d.meta_title}</p>
                        <p><b>Meta Description:</b> ${d.meta_description}</p>
                        <p><b>Meta Keywords:</b> ${d.meta_keywords}</p>
                    </div>
                </div>
            `;

            $('#viewContent').html(html);
            new bootstrap.Modal('#viewModal').show();
        });
    });


    // Delete
    let deleteId;

    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        $('#deleteServiceName').text($(this).data('name'));
        new bootstrap.Modal('#deleteModal').show();
    });

    $('#confirmDeleteBtn').click(function() {
        $.post(`/admin/service-details/${deleteId}`, {
            _token: '{{ csrf_token() }}',
            _method: 'DELETE'
        }, res => {
            toastr.success(res.message);
            table.ajax.reload();
            $('#deleteModal').modal('hide');
        });
    });

});
</script>
@endpush
