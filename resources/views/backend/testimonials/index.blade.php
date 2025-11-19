@extends('backend.layouts.master')

@section('title', 'Testimonials')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        margin-left: -50%;
        margin-top: -25px;
        text-align: center;
        font-size: 1.2em;
    }
    img.rounded-circle, img.rounded { object-fit: cover; }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Testimonials</h4>
            <button class="btn btn-primary" id="addBtn"><i class="fas fa-plus"></i> Add Testimonial</button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="testimonialTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Client</th>
                            <th>Company</th>
                            <th>Rating</th>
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
<div class="modal fade" id="testimonialModal" tabindex="-1" aria-labelledby="testimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 id="testimonialModalLabel">Add Testimonial</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="testimonialForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="testimonialId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Client Name *</label>
                            <input type="text" name="client_name" id="client_name" class="form-control" required>

                            <label class="mt-3">Client Position</label>
                            <input type="text" name="client_position" id="client_position" class="form-control">

                            <label class="mt-3">Company</label>
                            <input type="text" name="company" id="company" class="form-control">

                            <label class="mt-3">Rating (1-5)</label>
                            <input type="number" name="rating" id="rating" min="1" max="5" class="form-control" value="5">
                        </div>
                        <div class="col-md-6">
                            <label>Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                            <div id="imagePreview" class="mt-2"></div>

                            <label class="mt-3">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="0">

                            <div class="form-check mt-3">
                                <input type="checkbox" class="form-check-input" id="is_featured">
                                <label class="form-check-label" for="is_featured">Featured</label>
                            </div>

                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label>Content *</label>
                            <textarea name="content" id="content" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Testimonial Modal -->
<div class="modal fade" id="viewTestimonialModal" tabindex="-1" aria-labelledby="viewTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewTestimonialModalLabel">View Testimonial</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewTestimonialContent"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const table = $('#testimonialTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.testimonials.index') }}",
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'image', orderable:false, searchable:false },
            { data: 'client_name' },
            { data: 'company' },
            { data: 'rating' },
            { data: 'is_active', orderable:false, searchable:false },
            { data: 'action', orderable:false, searchable:false }
        ],
        responsive: true
    });

    const modal = new bootstrap.Modal(document.getElementById('testimonialModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewTestimonialModal'));

    $('#addBtn').click(() => {
        $('#testimonialForm')[0].reset();
        $('#testimonialId').val('');
        $('#testimonialModalLabel').text('Add Testimonial');
        $('#imagePreview').html('');
        modal.show();
    });

    $(document).on('click', '.edit-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/testimonials/${id}/edit`, res => {
            $('#testimonialModalLabel').text('Edit Testimonial');
            $('#testimonialId').val(res.id);
            $('#client_name').val(res.client_name);
            $('#client_position').val(res.client_position);
            $('#company').val(res.company);
            $('#content').val(res.content);
            $('#rating').val(res.rating);
            $('#sort_order').val(res.sort_order);
            $('#is_featured').prop('checked', res.is_featured);
            $('#is_active').prop('checked', res.is_active);
            if(res.image){
                const img = `{{ asset('storage') }}/${res.image}`;
                $('#imagePreview').html(`<img src="${img}" width="100" class="mt-2 rounded">`);
            } else {
                $('#imagePreview').html('');
            }
            modal.show();
        });
    });

    $('#testimonialForm').on('submit', function(e){
        e.preventDefault();
        const id = $('#testimonialId').val();
        const formData = new FormData(this);
        formData.append('is_featured', $('#is_featured').is(':checked') ? 1 : 0);
        formData.append('is_active', $('#is_active').is(':checked') ? 1 : 0);
        if(id) formData.append('_method', 'PUT');

        $.ajax({
            url: id ? `/admin/testimonials/${id}` : "{{ route('admin.testimonials.store') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                toastr.success(res.message);
                modal.hide();
                table.ajax.reload();
            },
            error: xhr => toastr.error('Error saving data')
        });
    });

    $(document).on('click', '.delete-btn', function(){
        const id = $(this).data('id');
        if(confirm('Are you sure?')){
            $.ajax({
                url: `/admin/testimonials/${id}`,
                type: 'POST',
                data: { _method:'DELETE' },
                success: res => {
                    toastr.success(res.message);
                    table.ajax.reload();
                },
                error: () => toastr.error('Failed to delete')
            });
        }
    });

    // View Testimonial like Services Modal
    $(document).on('click', '.view-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/testimonials/${id}`, res => {
            if(res.success){
                const t = res.data;
                let imgHtml = t.image ? `<img src="{{ asset('storage') }}/${t.image}" width="120" class="rounded mb-2">` : '';
                const html = `
                    <div class="text-center mb-3">${imgHtml}</div>
                    <p><strong>Client Name:</strong> ${t.client_name}</p>
                    <p><strong>Position:</strong> ${t.client_position || 'N/A'}</p>
                    <p><strong>Company:</strong> ${t.company || 'N/A'}</p>
                    <p><strong>Rating:</strong> ${t.rating}</p>
                    <p><strong>Featured:</strong> ${t.is_featured ? 'Yes' : 'No'}</p>
                    <p><strong>Status:</strong> ${t.is_active ? 'Active' : 'Inactive'}</p>
                    <p><strong>Content:</strong><br>${t.content}</p>
                `;
                $('#viewTestimonialContent').html(html);
                viewModal.show();
            } else {
                toastr.error(res.message || 'Failed to load testimonial details');
            }
        });
    });
});
</script>
@endpush
