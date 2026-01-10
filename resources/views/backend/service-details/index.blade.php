@extends('backend.layouts.master')

@section('title', 'Service Details')

@push('styles')
<style>
    /* Fix modal positioning and z-index */
    .modal {
        z-index: 1060 !important;
    }
    
    .modal-backdrop {
        z-index: 1050 !important;
    }
    
    /* Adjust modal position to account for sidebar */
    @media (min-width: 992px) {
        .modal-dialog {
            margin-left: 250px;
            margin-right: auto;
            max-width: calc(100% - 270px);
        }
    }
    
    /* Make modal more compact and centered */
    .modal-content {
        max-height: 90vh;
        margin: 2rem auto;
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    /* Style for the modal body */
    .modal-body {
        padding: 1.25rem;
        overflow-y: auto;
        max-height: calc(90vh - 120px);
    }
    
    /* Make form elements more compact */
    .form-label {
        margin-bottom: 0.25rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .form-control, .form-select, .select2-selection {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        min-height: calc(1.5em + 0.75rem);
    }
    
    .row {
        --bs-gutter-y: 0.75rem;
    }
    
    /* Make the modal header more compact */
    .modal-header {
        padding: 0.75rem 1.25rem;
    }
    
    /* Adjust the modal footer */
    .modal-footer {
        padding: 0.75rem 1.25rem;
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }
</style>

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

                <div class="modal-header bg-primary text-white py-2">
                    <h5 class="modal-title fs-6" id="modalTitle">Add Service Detail</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Service *</label>
                            @if(isset($serviceDetail))
                                <select name="service_id" id="service_id" class="form-select" required>
                                    <option value="">Select Service</option>
                                    @php
                                        $usedServices = \App\Models\ServiceDetail::pluck('service_id')->toArray();
                                    @endphp
                                    @foreach($services as $service)
                                        @if(!in_array($service->id, $usedServices) || $service->id == $serviceDetail->service_id)
                                            <option value="{{ $service->id }}" {{ $service->id == $serviceDetail->service_id ? 'selected' : '' }}>
                                                {{ $service->title }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            @else
                                @php
                                    $unusedServices = $services->filter(function($service) {
                                        return !\App\Models\ServiceDetail::where('service_id', $service->id)->exists();
                                    });
                                    $firstUnusedService = $unusedServices->first();
                                @endphp
                                <input type="hidden" name="service_id" value="{{ $firstUnusedService->id ?? '' }}">
                                <select class="form-select" disabled>
                                    <option value="">Select Service</option>
                                    @if($firstUnusedService)
                                        <option value="{{ $firstUnusedService->id }}" selected>{{ $firstUnusedService->title }}</option>
                                    @endif
                                </select>
                                @if(!$firstUnusedService)
                                    <div class="alert alert-warning mt-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        All services already have details. Please edit existing service details or add new services first.
                                    </div>
                                @endif
                            @endif
                            <div class="invalid-feedback">Required.</div>
                            @if(isset($serviceDetail))
                                <small class="text-muted">Note: Changing the service will replace the existing service details.</small>
                            @endif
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
                            <textarea id="short_description" name="short_description" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description *</label>
                            <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                            <div class="invalid-feedback">Please enter a description.</div>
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

                        <div class="col-12 mb-3">
                            <label for="features" class="form-label">Features *</label>
                            <textarea class="form-control" id="features" name="features" rows="3" required></textarea>
                            <small class="text-muted">Enter each feature on a new line</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Technologies</label>
                            <select id="technologies" name="technologies[]" class="form-select select2" multiple></select>
                        </div>

                        <div class="col-12 mt-2">
                            <hr class="my-2">
                            <h6 class="text-muted mb-2">SEO Settings</h6>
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
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content" style="width: 300px; margin: 0 auto;">
            <div class="modal-header bg-danger text-white p-2 px-3">
                <h6 class="modal-title m-0 fs-6">Delete Confirm</h6>
                <button type="button" class="btn-close btn-close-white m-0 p-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-2 px-3">
                <p class="mb-2 small">Delete <strong id="deleteServiceName" class="text-danger"></strong>?</p>
            </div>

            <div class="modal-footer p-2 px-3 justify-content-center">
                <button type="button" class="btn btn-xs btn-outline-secondary py-0 me-2" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-xs btn-danger py-0" id="confirmDeleteBtn">
                    Delete
                </button>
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

<!-- Custom JS for Service Details -->
<script src="{{ asset('backend/js/details.js') }}"></script>

@endpush
