@extends('backend.layouts.master')

@section('title', 'Footer Settings')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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

                    <label class="mt-3">Description</label>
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
