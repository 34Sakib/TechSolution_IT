@extends('backend.layouts.master')

@section('title', 'Manage Portfolios')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    .portfolio-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    .modal-dialog {
        max-width: 95%;
    }
    @media (min-width: 992px) {
        .modal-dialog {
            max-width: 900px;
        }
    }
    .image-preview {
        max-width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
    }
    .tech-badge {
        background: #e3f2fd;
        color: #1976d2;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin: 2px;
        display: inline-block;
    }
    .action-buttons {
        display: flex;
        gap: 4px;
        justify-content: center;
        flex-wrap: nowrap;
    }
    .action-buttons .btn {
        margin: 0;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h4>Portfolio Management</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPortfolioModal">
                <i class="fas fa-plus"></i> Add Portfolio
            </button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle" id="portfoliosTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portfolios as $portfolio)
                        <tr
                            data-id="{{ $portfolio->id }}"
                            data-title="{{ $portfolio->title }}"
                            data-description="{{ $portfolio->description }}"
                            data-category="{{ $portfolio->category }}"
                            data-client="{{ $portfolio->client ?? '' }}"
                            data-project_url="{{ $portfolio->project_url ?? '' }}"
                            data-status="{{ $portfolio->status }}"
                            data-sort_order="{{ $portfolio->sort_order }}"
                            data-is_featured="{{ $portfolio->is_featured ? 1 : 0 }}"
                            data-technologies="{{ $portfolio->technologies ?? '' }}"
                            data-completion_date="{{ $portfolio->completion_date ? $portfolio->completion_date->format('Y-m-d') : '' }}"
                            data-image="{{ $portfolio->image ?? '' }}"
                        >
                            <td>{{ $portfolio->id }}</td>
                            <td>
                                @if($portfolio->image)
                                    <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="portfolio-image">
                                @else
                                    <div class="portfolio-image bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $portfolio->title }}</strong>
                                @if($portfolio->is_featured)
                                    <span class="badge bg-warning text-dark ms-2">
                                        <i class="fas fa-star"></i> Featured
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $portfolio->category }}</span>
                            </td>
                            <td>{{ $portfolio->client ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $portfolio->status_color }}">
                                    {{ ucfirst($portfolio->status) }}
                                </span>
                            </td>
                            <td>
                                @if($portfolio->is_featured)
                                    <i class="fas fa-star text-warning"></i>
                                @else
                                    <i class="far fa-star text-muted"></i>
                                @endif
                            </td>
                            <td>{{ $portfolio->created_at->format('M d, Y') }}</td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <button class="btn btn-info btn-sm viewBtn" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-primary btn-sm editBtn" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm deleteBtn" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- CREATE MODAL --}}
<div class="modal fade" id="createPortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5>Create Portfolio</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label>Title *</label>
                            <input class="form-control" name="title" required>
                        </div>
                        <div class="col-12">
                            <label>Description *</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Category *</label>
                            <input class="form-control" name="category" required>
                        </div>
                        <div class="col-md-6">
                            <label>Client</label>
                            <input class="form-control" name="client">
                        </div>
                        <div class="col-md-6">
                            <label>Project URL</label>
                            <input class="form-control" name="project_url" type="url">
                        </div>
                        <div class="col-md-3">
                            <label>Completion Date</label>
                            <input class="form-control" name="completion_date" type="date">
                        </div>
                        <div class="col-md-3">
                            <label>Sort Order</label>
                            <input class="form-control" name="sort_order" type="number" min="0" value="0">
                        </div>
                        <div class="col-12">
                            <label>Technologies (comma-separated)</label>
                            <input class="form-control" name="technologies" placeholder="e.g., Laravel, Vue.js, MySQL">
                        </div>
                        <div class="col-md-6">
                            <label>Image</label>
                            <input class="form-control" name="image" type="file" accept="image/*">
                            <small class="text-muted">Max size: 2MB. Allowed: jpeg, png, jpg, gif, webp</small>
                        </div>
                        <div class="col-md-6">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                                <label class="form-check-label">Featured Portfolio</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editPortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST" data-ajax-form enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5>Edit Portfolio</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editPortfolioId">
                    <div class="row g-3">
                        <div class="col-12">
                            <label>Title *</label>
                            <input class="form-control" name="title" id="editTitle" required>
                        </div>
                        <div class="col-12">
                            <label>Description *</label>
                            <textarea class="form-control" name="description" id="editDescription" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Category *</label>
                            <input class="form-control" name="category" id="editCategory" required>
                        </div>
                        <div class="col-md-6">
                            <label>Client</label>
                            <input class="form-control" name="client" id="editClient">
                        </div>
                        <div class="col-md-6">
                            <label>Project URL</label>
                            <input class="form-control" name="project_url" id="editProjectUrl" type="url">
                        </div>
                        <div class="col-md-3">
                            <label>Completion Date</label>
                            <input class="form-control" name="completion_date" id="editCompletionDate" type="date">
                        </div>
                        <div class="col-md-3">
                            <label>Sort Order</label>
                            <input class="form-control" name="sort_order" id="editSortOrder" type="number" min="0">
                        </div>
                        <div class="col-12">
                            <label>Technologies (comma-separated)</label>
                            <input class="form-control" name="technologies" id="editTechnologies">
                        </div>
                        <div class="col-md-6">
                            <label>Image</label>
                            <input class="form-control" name="image" id="editImage" type="file" accept="image/*">
                            <div id="currentImagePreview" class="mt-2"></div>
                            <small class="text-muted">Max size: 2MB. Allowed: jpeg, png, jpg, gif, webp</small>
                        </div>
                        <div class="col-md-6">
                            <label>Status</label>
                            <select class="form-control" name="status" id="editStatus">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="editIsFeatured">
                                <label class="form-check-label">Featured Portfolio</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- VIEW MODAL --}}
<div class="modal fade" id="viewPortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="viewPortfolioTitle">Portfolio Details</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewPortfolioContent">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deletePortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteForm" method="POST" data-ajax-form>
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5>Delete Portfolio</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this portfolio?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom Scripts -->
<script src="{{ asset('backend/js/portfolios.js') }}"></script>
@endpush
