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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom JS -->
<script>
    window.testimonialConfig = {
        routes: {
            index: "{{ route('admin.testimonials.index') }}",
            store: "{{ route('admin.testimonials.store') }}"
        },
        storage: "{{ asset('storage') }}"
    };
</script>
<script src="{{ asset('backend/js/testimonials.js') }}"></script>

@endpush
