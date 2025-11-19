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

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#applications-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.job-applications.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'applicant',
                        name: 'applicant'
                    },
                    {
                        data: 'job_title',
                        name: 'job_title'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return data ? '<span class="badge bg-success">' + data + '</span>' :
                                '<span class="badge bg-secondary">Pending</span>';
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // View application
            $(document).on('click', '.view-application', function(e) {
                e.preventDefault();
                var id = $(this).data('id');

                $.ajax({
                    url: "{{ url('admin/job-applications') }}/" + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        $('#applicant_name').text(res.first_name + ' ' + res.last_name);
                        $('#applicant_email').text(res.email || 'N/A');
                        $('#applicant_phone').text(res.phone || 'N/A');
                        $('#job_title').text(res.job_listing ? res.job_listing.title : 'N/A');

                        $('#resume_link').html(res.resume_path ?
                            '<a href="/storage/' + res.resume_path +
                            '" target="_blank" class="btn btn-sm btn-info">' +
                            '<i class="fas fa-download me-1"></i> Download Resume</a>' :
                            'N/A');

                        $('#cover_letter_link').html(res.cover_letter_path ?
                            '<a href="/storage/' + res.cover_letter_path +
                            '" target="_blank" class="btn btn-sm btn-secondary">' +
                            '<i class="fas fa-download me-1"></i> Download Cover Letter</a>' :
                            'N/A');

                        $('#application_status').html('<span class="badge bg-' + getStatusColor(
                                res.status) + '">' +
                            res.status.charAt(0).toUpperCase() + res.status.slice(1) +
                            '</span>');
                        $('#application_notes').text(res.notes || 'N/A');

                        $('#viewApplicationModal').modal('show');
                    },
                    error: function() {
                        toastr.error('Failed to load application details');
                    }
                });
            });

            // Delete application with confirmation
            $(document).on('click', '.delete-application', function(e) {
                e.preventDefault();
                const deleteUrl = $(this).data('url');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    // Remove icon completely to avoid spinner
                    icon: undefined,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    customClass: {
                        confirmButton: 'btn btn-danger me-2 rounded-pill px-4',
                        cancelButton: 'btn btn-secondary rounded-pill px-4'
                    },
                    buttonsStyling: false,
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX request without any loading spinner
                        $.ajax({
                            url: deleteUrl,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: response.message ||
                                        'The application has been deleted.',
                                    icon: undefined, // no spinner, no icon
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        confirmButton: 'btn btn-success rounded-pill px-4'
                                    },
                                    buttonsStyling: false
                                }).then(() => {
                                    $('#applications-table').DataTable().ajax
                                        .reload(null, false);
                                });
                            },
                            error: function(xhr) {
                                let errorMsg =
                                    'Failed to delete the application. Please try again.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire({
                                    title: 'Error!',
                                    text: errorMsg,
                                    icon: undefined, // no spinner
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        confirmButton: 'btn btn-danger rounded-pill px-4'
                                    },
                                    buttonsStyling: false
                                });
                            }
                        });
                    }
                });
            });




            // Update Status Modal
            $(document).on('click', '.update-status', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var status = $(this).data('status');
                $('#status_application_id').val(id);
                $('#status_select').val(status);
                $('#status_notes').val('');
                $('#updateStatusModal').modal('show');
            });

            // Submit Status Update
            $(document).on('submit', '#updateStatusForm', function(e) {
                e.preventDefault();
                var id = $('#status_application_id').val();
                var formData = $(this).serialize();

                $.ajax({
                    url: "{{ url('admin/job-applications') }}/" + id + "/update-status",
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(res) {
                        $('#updateStatusModal').modal('hide');
                        toastr.success(res.success || 'Status updated successfully');
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        let errorMsg = 'Failed to update status';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        toastr.error(errorMsg);
                    }
                });
            });

            // Helper function to get status color
            function getStatusColor(status) {
                switch (status) {
                    case 'pending':
                        return 'warning';
                    case 'reviewed':
                        return 'info';
                    case 'interviewed':
                        return 'primary';
                    case 'hired':
                        return 'success';
                    case 'rejected':
                        return 'danger';
                    default:
                        return 'secondary';
                }
            }
        });
    </script>
@endpush
