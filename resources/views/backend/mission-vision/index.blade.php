@extends('backend.layouts.master')

@section('title', 'Mission & Vision Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- bs-custom-file-input CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.css">

<style>
    .action-btns {
        display: flex;
        gap: 5px;
    }
    
    .action-btns .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
    }
    
    .btn-view {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    
    .btn-view:hover {
        background-color: #138496;
        border-color: #117a8b;
        color: white;
    }
    
    .btn-edit {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }
    
    .btn-edit:hover {
        background-color: #e0a800;
        border-color: #d39e00;
        color: #212529;
    }
    
    .btn-delete {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .btn-delete:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }
    
    .img-thumbnail {
        max-height: 100px;
        object-fit: cover;
    }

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

    #iconPreview img {
        max-height: 100px;
        display: block;
        margin-top: 10px;
    }

    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }

    .btn + .btn {
        margin-left: 5px;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Mission & Vision Management</h4>
            <button type="button" class="btn btn-primary" id="addMissionVisionBtn">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="missionVisionTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="missionVisionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="missionVisionModalLabel">Add New Mission/Vision</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="missionVisionForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="missionVisionId" name="id">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6">
                            <label>Type *</label>
                            <select class="form-control mb-3" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="mission">Mission</option>
                                <option value="vision">Vision</option>
                            </select>

                            <label class="mt-3">Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>

                            <div class="form-group">
                                <label for="icon">Icon *</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i id="iconPreview" class="fas fa-icons"></i></span>
                                    <input type="text" class="form-control" id="icon" name="icon" placeholder="Enter Font Awesome icon class (e.g., fas fa-cog)" required>
                                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#iconPickerModal">
                                        <i class="fas fa-icons"></i> Pick Icon
                                    </button>
                                </div>
                                <small class="form-text text-muted">Enter a Font Awesome icon class or use the icon picker</small>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Changes</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select an Icon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <input type="text" id="iconSearch" class="form-control mb-3" placeholder="Search icons...">
                        <div class="list-group" id="iconCategories" style="max-height: 400px; overflow-y: auto;">
                            <a href="#" class="list-group-item list-group-item-action active" data-category="all">All Icons</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="solid">Solid</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="regular">Regular</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="brands">Brands</a>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div id="iconContainer" class="row g-3" style="max-height: 500px; overflow-y: auto;">
                            <!-- Icons will be loaded here via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewMissionVisionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title">View Mission/Vision</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="viewContent"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header"><h5>Confirm Delete</h5></div>
            <div class="modal-body">Are you sure you want to delete this item?</div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>

<script>
// Font Awesome icon data
const iconCategories = {
    'solid': [
        'fa-rocket', 'fa-bullseye', 'fa-lightbulb', 'fa-eye', 'fa-star', 'fa-flag', 
        'fa-chart-line', 'fa-users', 'fa-cog', 'fa-home', 'fa-envelope', 'fa-phone',
        'fa-globe', 'fa-heart', 'fa-search', 'fa-user', 'fa-lock', 'fa-image',
        'fa-calendar', 'fa-comment', 'fa-thumbs-up', 'fa-share', 'fa-download',
        'fa-upload', 'fa-trash', 'fa-edit', 'fa-save', 'fa-print', 'fa-camera',
        'fa-music', 'fa-film', 'fa-gamepad', 'fa-gift', 'fa-credit-card', 'fa-shopping-cart'
    ],
    'regular': [
        'fa-smile', 'fa-frown', 'fa-meh', 'fa-comment', 'fa-comments', 'fa-thumbs-up',
        'fa-thumbs-down', 'fa-star', 'fa-heart', 'fa-bookmark', 'fa-flag', 'fa-bell',
        'fa-calendar', 'fa-clock', 'fa-envelope', 'fa-paper-plane', 'fa-save',
        'fa-folder', 'fa-folder-open', 'fa-trash-alt', 'fa-edit', 'fa-copy', 'fa-paste',
        'fa-search', 'fa-print', 'fa-camera', 'fa-image', 'fa-video', 'fa-music',
        'fa-file', 'fa-file-alt', 'fa-file-pdf', 'fa-file-word', 'fa-file-excel', 'fa-file-powerpoint'
    ],
    'brands': [
        'fa-facebook', 'fa-twitter', 'fa-instagram', 'fa-linkedin', 'fa-youtube',
        'fa-github', 'fa-gitlab', 'fa-bitbucket', 'fa-stack-overflow', 'fa-google',
        'fa-apple', 'fa-windows', 'fa-android', 'fa-linux', 'fa-ubuntu', 'fa-js',
        'fa-html5', 'fa-css3-alt', 'fa-react', 'fa-angular', 'fa-vuejs', 'fa-node-js',
        'fa-python', 'fa-php', 'fa-java', 'fa-swift', 'fa-android', 'fa-apple', 'fa-windows'
    ]
};

// Function to load icons into the picker
function loadIcons(category = 'all', searchTerm = '') {
    const container = $('#iconContainer');
    container.empty();
    
    // Show loading state
    container.html('<div class="col-12 text-center py-5"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Loading icons...</p></div>');
    
    // Simulate loading delay
    setTimeout(() => {
        container.empty();
        let icons = [];
        
        if (category === 'all') {
            // Combine all icons from all categories
            Object.values(iconCategories).forEach(catIcons => {
                icons = [...icons, ...catIcons];
            });
        } else if (iconCategories[category]) {
            icons = iconCategories[category];
        }
        
        // Filter by search term if provided
        if (searchTerm) {
            const term = searchTerm.toLowerCase();
            icons = icons.filter(icon => icon.includes(term));
        }
        
        // Add icons to the container
        if (icons.length === 0) {
            container.html('<div class="col-12 text-center py-5">No icons found matching your search.</div>');
            return;
        }
        
        icons.forEach(icon => {
            const prefix = category === 'brands' ? 'fab' : (category === 'regular' ? 'far' : 'fas');
            const fullClass = `${prefix} ${prefix === 'fab' ? 'fa-' + icon.replace('fa-', '') : icon}`;
            
            container.append(`
                <div class="col-2 text-center mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm w-100 icon-select" data-icon="${fullClass}" title="${icon}">
                        <i class="${fullClass} fa-2x mb-2"></i><br>
                        <small class="d-block text-truncate">${icon}</small>
                    </button>
                </div>
            `);
        });
    }, 100);
}

$(function() {
    // Initialize icon picker
    loadIcons();
    
    // Handle icon category selection
    $('#iconCategories .list-group-item').on('click', function(e) {
        e.preventDefault();
        const category = $(this).data('category');
        $('#iconCategories .list-group-item').removeClass('active');
        $(this).addClass('active');
        loadIcons(category, $('#iconSearch').val());
    });
    
    // Handle icon search
    $('#iconSearch').on('input', function() {
        const category = $('#iconCategories .list-group-item.active').data('category');
        loadIcons(category, $(this).val());
    });
    
    // Handle icon selection
    $(document).on('click', '.icon-select', function() {
        const iconClass = $(this).data('icon');
        $('#icon').val(iconClass);
        $('#iconPreview').removeClass().addClass(iconClass);
        $('#iconPickerModal').modal('hide');
    });

    const table = $('#missionVisionTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.mission-vision.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {
                data: 'icon',
                name: 'icon',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return data ? `<i class="${data} fa-lg"></i>` : '';
                }
            },
            {data: 'title', name: 'title'},
            {data: 'type_formatted', name: 'type'},
            {
                data: 'status',
                render: function(data) {
                    return data 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'asc']]
    });

    // Preview icon before upload
    $("#icon").change(function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#iconPreview').html('<img src="' + e.target.result + '" class="img-thumbnail">');
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Add new button click
    $('#addMissionVisionBtn').click(function () {
        $('#missionVisionForm')[0].reset();
        $('#missionVisionId').val('');
        $('#icon').val('');
        $('#iconPreview').removeClass().addClass('fas fa-icons');
        $('#missionVisionModalLabel').text('Add New Mission/Vision');
        $('#missionVisionModal').modal('show');
    });

    // View button click
    $(document).on('click', '.view-btn', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: "{{ url('admin/mission-vision') }}/" + id,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                var content = `
                    <div class="text-center mb-4">
                        ${response.icon ? 
                            `<img src="{{ asset('storage/mission-vision/thumbnails/') }}/${response.icon}" 
                                  class="img-fluid rounded" style="max-height: 200px;">` : 
                            '<div class="text-muted">No image available</div>'
                        }
                    </div>
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Type:</th>
                            <td>${response.type.charAt(0).toUpperCase() + response.type.slice(1)}</td>
                        </tr>
                        <tr>
                            <th>Title:</th>
                            <td>${response.title}</td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>${response.description}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>${response.is_active ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-danger">Inactive</span>'}
                            </td>
                        </tr>
                    </table>
                `;
                
                $('#viewContent').html(content);
                $('#viewMissionVisionModal').modal('show');
            },
            error: function(xhr) {
                showToast('error', 'Error loading data');
            }
        });
    });

    // Edit button click
    $('body').on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        
        // Show loading state
        var $editBtn = $(this);
        $editBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: "{{ url('admin/mission-vision') }}/" + id + "/edit",
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // Reset form and set values
                $('#missionVisionForm')[0].reset();
                $('#missionVisionId').val(response.id);
                $('#type').val(response.type);
                $('#title').val(response.title);
                $('#description').val(response.description);
                $('#is_active').prop('checked', response.is_active == 1);
                
                // Set icon if exists
                if (response.icon) {
                    $('#icon').val(response.icon);
                    $('#iconPreview').removeClass().addClass(response.icon);
                } else {
                    $('#icon').val('');
                    $('#iconPreview').removeClass().addClass('fas fa-icons');
                }
                
                // Update modal title and show
                $('#missionVisionModalLabel').text('Edit Mission/Vision');
                $('#missionVisionModal').modal('show');
            },
            error: function(xhr) {
                console.error('Error loading data:', xhr);
                showToast('error', 'Error loading data. Please try again.');
            },
            complete: function() {
                // Re-enable button
                $editBtn.prop('disabled', false).html('<i class="fas fa-edit"></i>');
            }
        });
    });

    // Delete button click
    var deleteId;
    $(document).on('click', '.delete-btn', function() {
        deleteId = $(this).data('id');
        $('#deleteModal').modal('show');
    });

    // Confirm delete
    $('#confirmDelete').click(function() {
        var url = "{{ url('admin/mission-vision') }}/" + deleteId;
        
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            success: function(response) {
                $('#deleteModal').modal('hide');
                table.ajax.reload();
                showToast('success', response.success || 'Item deleted successfully');
            },
            error: function(xhr) {
                showToast('error', xhr.responseJSON?.message || 'Error deleting item');
            }
        });
    });

    // Form submission
    $('#missionVisionForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        var id = $('#missionVisionId').val();
        var url = id ? "{{ url('admin/mission-vision') }}/" + id : "{{ route('admin.mission-vision.store') }}";
        var method = id ? 'POST' : 'POST';
        
        // Add _method for PUT request
        if (id) {
            formData.append('_method', 'PUT');
        }
        
        $.ajax({
            url: url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#missionVisionModal').modal('hide');
                table.ajax.reload();
                showToast('success', response.success || 'Operation completed successfully');
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessage = '';
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    showToast('error', errorMessage);
                } else {
                    showToast('error', xhr.responseJSON?.message || 'An error occurred');
                }
            }
        });
    });

    // Toast function
    function showToast(icon, message) {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 5000
        };
        toastr[icon](message);
    }
});
</script>

@endpush
