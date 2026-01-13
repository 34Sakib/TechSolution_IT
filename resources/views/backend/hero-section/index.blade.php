@extends('backend.layouts.master')

@section('title', 'Hero Section Settings')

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
        
        #heroTable {
            font-size: 0.875rem;
        }
        
        #heroTable th,
        #heroTable td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        @media (max-width: 576px) {
            #heroTable th:nth-child(3),
            #heroTable td:nth-child(3),
            #heroTable th:nth-child(4),
            #heroTable td:nth-child(4),
            #heroTable th:nth-child(5),
            #heroTable td:nth-child(5) {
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
        
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        /* Image thumbnail responsive */
        .img-thumbnail {
            max-width: 100px;
            height: auto;
        }
        
        /* Alert responsive */
        .alert {
            font-size: 0.875rem;
            padding: 0.75rem 1rem;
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
        
        .btn-sm {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        /* Hide more columns on very small screens */
        @media (max-width: 480px) {
            #heroTable th:nth-child(2),
            #heroTable td:nth-child(2) {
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
            <h4>Hero Sections</h4>
            <button class="btn btn-primary" id="addHeroBtn" {{ $heros->count() > 0 ? 'disabled' : '' }}>
                <i class="fas fa-plus"></i> Add Hero Section
            </button>
        </div>
        
        @if($heros->count() > 0)
        <div class="alert alert-info mb-3">
            <i class="fas fa-info-circle"></i> A hero section already exists. You can only edit or delete the existing one.
        </div>
        @endif

        <div class="card">
            <div class="card-body">
                <table id="heroTable" class="table table-bordered table-striped w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Button 1</th>
                            <th>Button 2</th>
                            <th>Video Thumbnail</th>
                            <th>Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($heros as $hero)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $hero->title }}</td>
                            <td>{{ $hero->description }}</td>
                            <td>{{ $hero->button1_text }}</td>
                            <td>{{ $hero->button2_text }}</td>
                            <td>
                                @if($hero->video_thumbnail)
                                <img src="{{ asset($hero->video_thumbnail) }}" class="img-thumbnail" style="max-width: 200px;">
                                @endif
                            </td>
                            <td>
                                @if($hero->status == 1)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewHeroModal" data-id="{{ $hero->id }}">View</button>
                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#heroModal" data-id="{{ $hero->id }}">Edit</button>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteHeroModal" data-id="{{ $hero->id }}">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal fade" id="heroModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="heroModalLabel">Add Hero Section</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="heroForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="hero_id">

                <div class="modal-body">

                    <label>Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required>

                    <label class="mt-3">Description *</label>
                    <textarea id="description" name="description" class="form-control" rows="3" required></textarea>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>Button 1 Text</label>
                            <input type="text" id="button1_text" name="button1_text" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Button 1 URL</label>
                            <input type="url" id="button1_url" name="button1_url" class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Button 2 Text</label>
                            <input type="text" id="button2_text" name="button2_text" class="form-control">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label>Button 2 URL</label>
                            <input type="url" id="button2_url" name="button2_url" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Video File</label>
                        <input type="file" name="video" id="video" class="form-control" accept="video/*">
                        <small class="text-muted">Max size: 100MB, Formats: MP4, MOV, AVI, WMV</small>
                        <div id="videoPreview" class="mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label>Video Thumbnail (Optional)</label>
                        <input type="file" name="video_thumbnail" id="video_thumbnail" class="form-control" accept="image/*">
                        <small class="text-muted">Will be auto-generated if not provided</small>
                        <div id="thumbnailPreview" class="mt-2"></div>
                    </div>

                    <label class="mt-3">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>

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
<div class="modal fade" id="viewHeroModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Hero Section Details</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewHeroContent"></div>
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

<!-- Custom Script for Hero Section Management -->
<script src="{{ asset('backend/js/hero-section.js') }}"></script>

@endpush
