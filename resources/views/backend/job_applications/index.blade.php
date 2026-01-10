@extends('backend.layouts.master')

@section('title', 'Job Applications')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
    </style>
@endpush

@section('content')
    <div class="main-content">
        <div class="content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Job Applications</h4>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle w-100" id="applications-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Applicant</th>
                                <th>Job Title</th>
                                <th>Status</th>
                                <th>Applied On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- View Application Modal -->
    <div class="modal fade" id="viewApplicationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">Application Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td id="applicant_name"></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td id="applicant_email"></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td id="applicant_phone"></td>
                        </tr>
                        <tr>
                            <th>Job Title</th>
                            <td id="job_title"></td>
                        </tr>
                        <tr>
                            <th>Resume</th>
                            <td id="resume_link"></td>
                        </tr>
                        <tr>
                            <th>Cover Letter</th>
                            <td id="cover_letter_link"></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td id="application_status"></td>
                        </tr>
                        <tr>
                            <th>Notes</th>
                            <td id="application_notes"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="updateStatusForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title">Update Status</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="status_application_id">
                        <div class="mb-3">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status_select">
                                <option value="pending">Pending</option>
                                <option value="reviewed">Reviewed</option>
                                <option value="interviewed">Interviewed</option>
                                <option value="hired">Hired</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Notes</label>
                            <textarea class="form-control" name="notes" id="status_notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom JS -->
    <script src="{{ asset('backend/js/job-application.js') }}"></script>

@endpush
