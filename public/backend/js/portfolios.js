/**
 * Portfolio Management JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable
    const table = $('#portfoliosTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        responsive: true,
        columnDefs: [
            { orderable: false, targets: [8] }, // Disable sorting on actions column
            { className: "text-center", targets: [0, 6, 7, 8] } // Center specific columns
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search portfolios...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });

    // Handle view button click
    $(document).on('click', '.viewBtn', function() {
        const row = $(this).closest('tr');
        const portfolioId = row.data('id');
        const title = row.data('title');
        const description = row.data('description');
        const category = row.data('category');
        const client = row.data('client');
        const projectUrl = row.data('project_url');
        const status = row.data('status');
        const isFeatured = row.data('is_featured') === 1;
        const technologies = row.data('technologies');
        const completionDate = row.data('completion_date');
        const image = row.data('image');

        // Build technologies badges
        let techBadges = '';
        if (technologies) {
            const techArray = technologies.split(',').map(tech => tech.trim());
            techBadges = techArray.map(tech => `<span class="tech-badge">${tech}</span>`).join('');
        }

        // Build modal content
        const modalContent = `
            <div class="row">
                <div class="col-md-4">
                    ${image ? `<img src="${asset('storage/' + image)}" alt="${title}" class="img-fluid rounded mb-3">` : 
                    '<div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;"><i class="fas fa-image text-muted fa-2x"></i></div>'}
                </div>
                <div class="col-md-8">
                    <h5>${title}</h5>
                    ${isFeatured ? '<span class="badge bg-warning text-dark mb-2"><i class="fas fa-star"></i> Featured</span>' : ''}
                    <p><strong>Category:</strong> <span class="badge bg-info">${category}</span></p>
                    ${client ? `<p><strong>Client:</strong> ${client}</p>` : ''}
                    ${projectUrl ? `<p><strong>Project URL:</strong> <a href="${projectUrl}" target="_blank">${projectUrl}</a></p>` : ''}
                    ${completionDate ? `<p><strong>Completion Date:</strong> ${new Date(completionDate).toLocaleDateString()}</p>` : ''}
                    <p><strong>Status:</strong> <span class="badge bg-${getStatusColor(status)}">${ucfirst(status)}</span></p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <h6>Description:</h6>
                    <p>${description}</p>
                </div>
            </div>
            ${techBadges ? `
            <div class="row">
                <div class="col-12">
                    <h6>Technologies:</h6>
                    <div>${techBadges}</div>
                </div>
            </div>
            ` : ''}
        `;

        // Set modal content
        $('#viewPortfolioTitle').text(title);
        $('#viewPortfolioContent').html(modalContent);
        
        // Show the modal
        const viewModal = new bootstrap.Modal(document.getElementById('viewPortfolioModal'));
        viewModal.show();
    });

    // Handle edit button click
    $(document).on('click', '.editBtn', function() {
        const row = $(this).closest('tr');
        const portfolioId = row.data('id');
        const title = row.data('title');
        const description = row.data('description');
        const category = row.data('category');
        const client = row.data('client');
        const projectUrl = row.data('project_url');
        const status = row.data('status');
        const sortOrder = row.data('sort_order');
        const isFeatured = row.data('is_featured') === 1;
        const technologies = row.data('technologies');
        const completionDate = row.data('completion_date');
        const image = row.data('image');

        // Set form values
        $('#editPortfolioId').val(portfolioId);
        $('#editTitle').val(title);
        $('#editDescription').val(description);
        $('#editCategory').val(category);
        $('#editClient').val(client);
        $('#editProjectUrl').val(projectUrl);
        $('#editStatus').val(status);
        $('#editSortOrder').val(sortOrder);
        $('#editIsFeatured').prop('checked', isFeatured);
        $('#editTechnologies').val(technologies);
        $('#editCompletionDate').val(completionDate);

        // Show current image preview
        if (image) {
            $('#currentImagePreview').html(`
                <div class="mt-2">
                    <small class="text-muted d-block mb-1">Current Image:</small>
                    <img src="${asset('storage/' + image)}" alt="Current image" class="image-preview">
                </div>
            `);
        } else {
            $('#currentImagePreview').html('');
        }

        // Set form action
        $('#editForm').attr('action', `/admin/portfolios/${portfolioId}`);
        
        // Show the modal
        const editModal = new bootstrap.Modal(document.getElementById('editPortfolioModal'));
        editModal.show();
    });

    // Handle delete button click
    $(document).on('click', '.deleteBtn', function() {
        const portfolioId = $(this).closest('tr').data('id');
        const portfolioTitle = $(this).closest('tr').data('title');
        
        // Set form action
        $('#deleteForm').attr('action', `/admin/portfolios/${portfolioId}`);
        
        // Update modal content
        $('#deletePortfolioModal .modal-body').html(
            `Are you sure you want to delete portfolio: <strong>${portfolioTitle}</strong>?`
        );
        
        // Show the modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deletePortfolioModal'));
        deleteModal.show();
    });

    // Handle AJAX form submission for edit and delete
    $('form[data-ajax-form]').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = new FormData(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        
        // Disable submit button and show loading state
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
        
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Show success message
                toastr.success(response.message || 'Operation completed successfully');
                
                // Close the modal
                const modalId = form.closest('.modal').attr('id');
                const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
                modal.hide();
                
                // Reload the page to reflect changes
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred';
                
                // Try to get error message from response
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        errorMessage = xhr.responseText || 'An error occurred';
                    }
                }
                
                // Handle validation errors
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    let errorList = '<ul class="text-start">';
                    for (const field in errors) {
                        errorList += `<li>${errors[field][0]}</li>`;
                    }
                    errorList += '</ul>';
                    errorMessage += errorList;
                }
                
                toastr.error(errorMessage);
                
                // Re-enable submit button
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Handle image preview for file inputs
    $('input[type="file"][name="image"]').on('change', function() {
        const file = this.files[0];
        const previewId = $(this).attr('id') === 'editImage' ? 'currentImagePreview' : null;
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (previewId) {
                    $('#' + previewId).html(`
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">New Image Preview:</small>
                            <img src="${e.target.result}" alt="Preview" class="image-preview">
                        </div>
                    `);
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Handle modal hidden event to reset form
    $('.modal').on('hidden.bs.modal', function() {
        const form = $(this).find('form');
        form.trigger('reset');
        form.find('.form-control.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').remove();
        
        // Clear image previews
        $('#currentImagePreview').html('');
    });

    // Initialize Toastr options
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 5000
    };
});

// Helper functions
function getStatusColor(status) {
    const colors = {
        'draft': 'secondary',
        'published': 'success',
        'archived': 'warning'
    };
    return colors[status] || 'secondary';
}

function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function asset(path) {
    // This should match your Laravel asset helper
    return '/' + path;
}
