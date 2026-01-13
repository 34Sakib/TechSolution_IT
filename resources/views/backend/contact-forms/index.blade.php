@extends('backend.layouts.master')

@section('title', 'Contact Forms Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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
        
        #contactFormsTable {
            font-size: 0.875rem;
        }
        
        #contactFormsTable th,
        #contactFormsTable td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        @media (max-width: 576px) {
            #contactFormsTable th:nth-child(5),
            #contactFormsTable td:nth-child(5),
            #contactFormsTable th:nth-child(6),
            #contactFormsTable td:nth-child(6) {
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
        
        /* Action buttons responsive */
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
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
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Contact Form Submissions</h4>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="contactFormsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Newsletter</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Contact Modal -->
<div class="modal fade" id="viewContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title">Contact Form Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="viewContactContent"></div>
                <hr>
                <h6>Reply to Customer</h6>
                <form id="replyForm">
                    @csrf
                    <input type="hidden" id="reply-id">
                    <div class="mb-3">
                        <label for="reply-message" class="form-label">Reply Message</label>
                        <textarea class="form-control" id="reply-message" rows="4" placeholder="Type your reply here..."></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Reply</button>
                        <div>
                            <button type="button" class="btn btn-success mark-read-btn me-2"><i class="fas fa-check"></i> Mark as Read</button>
                            <button type="button" class="btn btn-danger delete-btn"><i class="fas fa-trash"></i> Delete</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Contact Modal -->
<div class="modal fade" id="editContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">Edit Contact Form Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm">
                @csrf
                <input type="hidden" id="edit-id" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" id="edit-first-name" name="first_name" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="edit-last-name" name="last_name" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit-email" name="email" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit-phone" name="phone" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <input type="text" class="form-control" id="edit-company" name="company" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" id="edit-subject" name="subject" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" id="edit-message" name="message" rows="3" readonly></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="edit-newsletter" name="newsletter" value="1" disabled>
                        <label class="form-check-label">Subscribed to newsletter</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="edit-is-read" name="is_read" value="1">
                        <label class="form-check-label">Mark as Read</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('backend/js/contact-form.js') }}"></script>

@endpush
