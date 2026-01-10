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
        ajax: "/admin/mission-vision",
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
            url: "/admin/mission-vision/" + id,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                var content = `
                    <div class="text-center mb-4">
                        ${response.icon ? 
                            `<div class="d-flex justify-content-center align-items-center" style="height: 100px; font-size: 48px;">
                                <i class="${response.icon}"></i>
                            </div>` : 
                            '<div class="text-muted">No icon selected</div>'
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
            url: "/admin/mission-vision/" + id + "/edit",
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
        var url = "/admin/mission-vision/" + deleteId;
        
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
        var url = id ? "/admin/mission-vision/" + id : "/admin/mission-vision";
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