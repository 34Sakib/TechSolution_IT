@extends('backend.layouts.master')

@section('title', 'Pricing Plans')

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

    .feature-item { display: flex; align-items: center; margin-bottom: 10px; }
    .feature-item input { flex: 1; }
    .feature-item button { margin-left: 5px; }
    
    /* Responsive styles */
    @media (max-width: 768px) {
        .main-content {
            padding: 1rem 0.5rem;
        }
        
        .card {
            margin-bottom: 1rem;
            border-radius: 0.5rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch !important;
        }
        
        .d-flex.justify-content-between h4 {
            text-align: center;
            margin-bottom: 0;
        }
        
        /* DataTables responsive */
        .dataTables_wrapper {
            overflow-x: auto;
        }
        
        #pricingPlansTable {
            font-size: 0.875rem;
        }
        
        #pricingPlansTable th,
        #pricingPlansTable td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        @media (max-width: 576px) {
            #pricingPlansTable th:nth-child(5),
            #pricingPlansTable td:nth-child(5) {
                display: none;
            }
        }
        
        /* Modal responsive */
        .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }
        
        .modal-body {
            padding: 1rem;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }
        
        .modal-footer {
            padding: 0.75rem 1rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .modal-footer .btn {
            flex: 1;
            min-width: 100px;
        }
        
        /* Form responsive */
        .row {
            margin: 0;
        }
        
        .row .col-md-6,
        .row .col-md-3,
        .row .col-md-12 {
            padding: 0 0.25rem;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            font-size: 0.875rem;
        }
        
        .form-label {
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        
        /* Button responsive */
        .btn {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
        
        /* Feature items responsive */
        .feature-item {
            flex-direction: column;
            align-items: stretch;
            gap: 0.5rem;
        }
        
        .feature-item input {
            margin-bottom: 0.5rem;
        }
        
        .feature-item button {
            margin-left: 0;
            width: 100%;
        }
        
        /* Input group responsive */
        .input-group {
            flex-direction: column;
        }
        
        .input-group .input-group-text {
            border-radius: 0.375rem 0.375rem 0 0;
            border-bottom: none;
            margin-bottom: -1px;
        }
        
        .input-group .form-control {
            border-radius: 0 0 0.375rem 0.375rem;
        }
        
        /* Select2 responsive */
        .select2-container {
            width: 100% !important;
        }
    }
    
    @media (max-width: 480px) {
        .container-fluid {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        h4 {
            font-size: 1.1rem;
        }
        
        .modal-header h5 {
            font-size: 1rem;
        }
        
        .form-control {
            padding: 0.375rem 0.5rem;
        }
        
        .btn {
            font-size: 0.8rem;
            padding: 0.375rem 0.75rem;
        }
        
        /* Hide more columns on very small screens */
        @media (max-width: 480px) {
            #pricingPlansTable th:nth-child(3),
            #pricingPlansTable td:nth-child(3) {
                display: none;
            }
        }
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Pricing Plans</h4>
            <button type="button" class="btn btn-primary" id="addPlanBtn">
                <i class="fas fa-plus"></i> Add New Plan
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="pricingPlansTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="pricingPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="pricingPlanModalLabel">Add New Pricing Plan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="pricingPlanForm" method="POST">
                @csrf
                <input type="hidden" id="plan_id" name="id">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Plan Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Billing Period *</label>
                            <select class="form-control" id="period" name="period" required>
                                <option value="month">Per Month</option>
                                <option value="year">Per Year</option>
                                <option value="week">Per Week</option>
                                <option value="day">Per Day</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Description</label>
                        <textarea id="description" name="description" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mt-3">
                        <label>Features *</label>
                        <div id="features-container"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addFeature">
                            <i class="fas fa-plus"></i> Add Feature
                        </button>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label for="button_text">Button Text *</label>
                            <input type="text" class="form-control" id="button_text" name="button_text" value="Get Started" required>
                        </div>
                        <div class="col-md-6">
                            <label for="button_link">Button Link</label>
                            <input type="url" class="form-control" id="button_link" name="button_link" placeholder="https://example.com/signup">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                            <label class="form-check-label" for="is_featured">Featured Plan</label>
                        </div>
                        <div class="col-md-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="col-md-4">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="savePlanBtn">Save Plan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Plan Details</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center" id="viewPlanContent"></div>

        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deletePlanName">this pricing plan</strong>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash-alt me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Moment.js for date formatting -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

<!-- Custom JS for Pricing Plans -->
<script src="{{ asset('backend/js/pricing.js') }}"></script>

@endpush
