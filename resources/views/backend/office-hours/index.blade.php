@extends('backend.layouts.master')

@section('title', 'Office Hours Management')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
#formModal .modal-body .form-label {
    font-size: 0.9rem;
    font-weight: 600;
}
#formModal .form-control, 
#formModal .form-select {
    border-radius: 6px;
}
#formModal .form-check-label {
    margin-left: 5px;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Office Hours Management</h4>
            <button type="button" class="btn btn-primary" id="addBtn">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="office-hours-table" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Day</th>
                            <th>Hours</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="officeForm">
        @csrf
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="formTitle">Create Office Hours</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <!-- UPDATED BEAUTIFUL FORM BODY -->
          <div class="modal-body">
              <input type="hidden" id="officeHourId">

              <div class="row g-3">

                  <!-- Day -->
                  <div class="col-md-6">
                      <label class="form-label">Day <span class="text-danger">*</span></label>
                      <select name="day" id="day" class="form-select" required>
                          <option value="">Select Day</option>
                          @foreach(\App\Models\OfficeHour::DAYS as $key => $label)
                              <option value="{{ $key }}">{{ $label }}</option>
                          @endforeach
                      </select>
                  </div>

                  <!-- Active -->
                  <div class="col-md-6 d-flex align-items-end">
                      <div class="form-check form-switch">
                          <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                          <label class="form-check-label" for="is_active">Active Status</label>
                      </div>
                  </div>

                  <div class="row">
    <!-- Opening Time -->
    <div class="col-md-4">
        <label for="opening_time" class="form-label">Opening Time</label>
        <input type="time" id="opening_time" name="opening_time" class="form-control">
    </div>

    <!-- Closing Time -->
    <div class="col-md-4">
        <label for="closing_time" class="form-label">Closing Time</label>
        <input type="time" id="closing_time" name="closing_time" class="form-control">
    </div>

    <!-- Closed Toggle -->
    <div class="col-md-4 d-flex align-items-center mt-4">
        <label class="form-label me-2 mb-0">Closed</label>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_closed" name="is_closed">
        </div>
    </div>
</div>


                  <!-- Time Zone -->
                  <div class="col-md-6">
                      <label class="form-label">Time Zone <span class="text-danger">*</span></label>
                      <select name="time_zone" id="time_zone" class="form-select" required>
                          <option value="">Select Time Zone</option>
                          <option value="Asia/Dhaka" selected>Asia/Dhaka (GMT+6)</option>
                          <option value="UTC">UTC</option>
                          <option value="America/New_York">America/New York (EST)</option>
                          <option value="America/Chicago">America/Chicago (CST)</option>
                          <option value="America/Denver">America/Denver (MST)</option>
                          <option value="America/Los_Angeles">America/Los Angeles (PST)</option>
                          <option value="Europe/London">Europe/London (GMT)</option>
                          <option value="Europe/Paris">Europe/Paris (CET)</option>
                          <option value="Asia/Tokyo">Asia/Tokyo (JST)</option>
                          <option value="Australia/Sydney">Australia/Sydney (AEST)</option>
                      </select>
                  </div>

                  <!-- Order -->
                  <div class="col-md-6">
                      <label class="form-label">Display Order</label>
                      <input type="number" name="order" id="order" class="form-control" min="0" value="0">
                  </div>

              </div>
          </div>
          <!-- END UPDATED FORM -->

          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" id="saveBtn" class="btn btn-primary">Save Changes</button>
          </div>
        </div>
    </form>
  </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <h5 class="modal-title">Office Hour Details</h5>
        <button type="button" classbtn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewContent"></div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this office hour entry? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('backend/js/office.js') }}"></script>

@endpush
