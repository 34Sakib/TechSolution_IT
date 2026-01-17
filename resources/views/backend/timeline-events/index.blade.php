@extends('backend.layouts.master')

@section('title', 'Timeline Events')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    #timelineEventsTable .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        margin-left: -50%;
        margin-top: -25px;
        text-align: center;
        font-size: 1.2em;
    }

    .modal-lg {
        max-width: 700px;
    }

    .form-label {
        font-weight: 500;
    }

    .swal2-popup {
        font-size: 1rem;
    }

    .swal2-title {
        font-weight: 600;
    }

    .swal2-icon {
        font-size: 3rem !important;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Timeline Events</h4>
            <button type="button" class="btn btn-primary" id="addTimelineEventBtn">
                <i class="fas fa-plus"></i> Add New Event
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="timelineEventsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Year</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th width="120" class="text-end">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="timelineEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Add Timeline Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="timelineEventForm">
                @csrf
                <input type="hidden" id="eventId" name="id">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Year *</label>
                            <input type="text" class="form-control" id="year" name="year" placeholder="e.g. 2025" required>

                            <label class="form-label mt-3">Sort Order</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0">

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Event title" required>

                            <label class="form-label mt-3">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="saveBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Timeline Event Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p><strong>Year:</strong> <span id="viewYear"></span></p>
                <p><strong>Title:</strong> <span id="viewTitle"></span></p>
                <p><strong>Description:</strong> <span id="viewDescription"></span></p>
                <p><strong>Status:</strong> <span id="viewStatus" class="badge"></span></p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom JS -->
<script>
    window.timelineConfig = {
        routes: {
            index: "{{ route('admin.timeline-events.index') }}",
            store: "{{ route('admin.timeline-events.store') }}"
        },
        csrf: "{{ csrf_token() }}"
    };
</script>
<script src="{{ asset('backend/js/timeline.js') }}"></script>

@endpush
