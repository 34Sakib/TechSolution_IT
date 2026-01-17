@extends('backend.layouts.master')

@section('title', 'Footer Settings')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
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
        
        #footerTable {
            font-size: 0.875rem;
        }
        
        #footerTable th,
        #footerTable td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        @media (max-width: 576px) {
            #footerTable th:nth-child(3),
            #footerTable td:nth-child(3),
            #footerTable th:nth-child(4),
            #footerTable td:nth-child(4) {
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
        
        .row .col-md-6 {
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
        
        /* Action buttons responsive */
        .btn-group-vertical {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group-vertical .btn {
            margin-bottom: 0.25rem;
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
            #footerTable th:nth-child(2),
            #footerTable td:nth-child(2) {
                display: none;
            }
        }
        
        /* Stack action buttons vertically on very small screens */
        .btn-group-vertical {
            width: 100%;
        }
        
        .btn-group-vertical .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between mb-4">
            <h4>Footer Settings</h4>

            <button class="btn btn-primary" id="addFooterBtn"
                {{ \App\Models\FooterSetting::count() > 0 ? 'disabled' : '' }}>
                <i class="fas fa-plus"></i> Add Footer Info
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="footerTable" class="table table-bordered table-striped w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal fade" id="footerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="footerModalLabel">Add Footer</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="footerForm">
                @csrf
                <input type="hidden" id="formMethod" value="POST">
                <input type="hidden" id="footer_id">

                <div class="modal-body">

                    <label>Company Name *</label>
                    <input type="text" id="company_name" name="company_name" class="form-control">

                    <label class="mt-3">Company Logo</label>
                    <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                    <div class="mb-3">
                        <small class="text-muted">Upload company logo (PNG, JPG, JPEG recommended)</small>
                    </div>
                    @if(isset($footer) && $footer->logo)
                        <div class="mt-2">
                            <img src="{{ asset($footer->logo) }}" alt="Current Logo" style="max-height: 60px;" class="img-thumbnail">
                            <br>
                            <small class="text-muted">Current logo: {{ $footer->logo }}</small>
                        </div>
                    @endif

                    <div class="mt-3">
                        <label>Description</label>
                    </div>
                    <textarea id="description" name="description" class="form-control"></textarea>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>Facebook URL</label>
                            <input type="text" id="facebook_url" name="facebook_url" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Twitter URL</label>
                            <input type="text" id="twitter_url" name="twitter_url" class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>LinkedIn URL</label>
                            <input type="text" id="linkedin_url" name="linkedin_url" class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Instagram URL</label>
                            <input type="text" id="instagram_url" name="instagram_url" class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>YouTube URL</label>
                            <input type="text" id="youtube_url" name="youtube_url" class="form-control">
                        </div>
                    </div>

                    <label class="mt-3">Address</label>
                    <input type="text" id="address" name="address" class="form-control">

                    <label class="mt-3">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control">

                    <label class="mt-3">Email</label>
                    <input type="email" id="email" name="email" class="form-control">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- View Modal --}}
<div class="modal fade" id="viewFooterModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Footer Details</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewFooterContent"></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('backend/js/footer.js') }}"></script>

@endpush
