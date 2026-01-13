/**
 * Users Management JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable
    const table = $('#usersTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        responsive: true,
        columnDefs: [
            { orderable: false, targets: [6] }, // Disable sorting on actions column
            { className: "text-center", targets: [0, 5, 6] } // Center specific columns
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search users...",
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

    // Handle edit button click
    $(document).on('click', '.editBtn', function() {
        const row = $(this).closest('tr');
        const userId = row.data('id');
        const userName = row.data('name');
        const userEmail = row.data('email');
        const isActive = row.data('active') === 1;
        const userRoles = row.data('roles');

        // Set form values
        $('#editUserId').val(userId);
        $('#editName').val(userName);
        $('#editEmail').val(userEmail);
        $('#editActive').prop('checked', isActive);

        // Uncheck all role checkboxes first
        $('.edit-role').prop('checked', false);
        
        // Check the roles that the user has
        if (userRoles && userRoles.length > 0) {
            userRoles.forEach(roleId => {
                $(`.edit-role[value="${roleId}"]`).prop('checked', true);
            });
        }

        // Set form action
        $('#editForm').attr('action', `/admin/users/${userId}`);
        
        // Show the modal
        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        editModal.show();
    });

    // Handle delete button click
    $(document).on('click', '.deleteBtn', function() {
        const userId = $(this).closest('tr').data('id');
        const userName = $(this).closest('tr').data('name');
        
        // Set form action
        $('#deleteForm').attr('action', `/admin/users/${userId}`);
        
        // Update modal content
        $('#deleteUserModal .modal-body').html(
            `Are you sure you want to delete user: <strong>${userName}</strong>?`
        );
        
        // Show the modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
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
                
                toastr.error(errorMessage);
                
                // Re-enable submit button
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Handle modal hidden event to reset form
    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('form').trigger('reset');
        $(this).find('.form-control.is-invalid').removeClass('is-invalid');
        $(this).find('.invalid-feedback').remove();
    });

    // Initialize Toastr options
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 5000
    };
});