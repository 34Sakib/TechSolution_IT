// Show toastr notifications if there are any
if (typeof toastr !== 'undefined') {
    if (typeof successMessage !== 'undefined') {
        toastr.success(successMessage);
    }
    if (typeof errorMessage !== 'undefined') {
        toastr.error(errorMessage);
    }
}

// Initialize DataTable
$(document).ready(function() {
    // Make deleteProject function globally available
    window.deleteProject = function(projectId) {
        const form = document.getElementById('deleteForm' + projectId);
        const url = form.action;
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Show loading state
        const deleteBtn = form.querySelector('button[type="button"]');
        const originalBtnText = deleteBtn.innerHTML;
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...';
        
        // Send AJAX request
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'X-HTTP-Method-Override': 'DELETE'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteProjectModal' + projectId));
                if (modal) {
                    modal.hide();
                }
                
                // Show success message
                toastr.success(data.message);
                
                // Reload the page after a short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                throw new Error(data.message || 'Failed to delete project');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error(error.message || 'An error occurred while deleting the project');
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalBtnText;
        });
    }

    // Adjust body padding when DataTable initializes
    $('body').css('padding-right', '0');
    
    const projectsTable = $('#projectsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#projectsTable').data('url'),
        scrollX: true,
        autoWidth: true,
        responsive: false,
        scrollCollapse: true,
        fixedHeader: {
            header: true,
            headerOffset: 0
        },
        columnDefs: [
            { orderable: false, targets: -1 },  // Disable sorting for action column
            { width: '5%', targets: 0 },       // #
            { width: '20%', targets: 1 },      // Project Name
            { width: '15%', targets: 2 },      // Client
            { width: '10%', targets: 3 },      // Status
            { width: '15%', targets: 4 },      // Progress
            { width: '15%', targets: 5 },      // Due Date
            { width: '10%', targets: 6 },      // Budget
            { width: '10%', targets: -1 }      // Actions
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'project_name', name: 'project_name' },
            { data: 'client', name: 'client' },
            { data: 'status', name: 'status' },
            { data: 'progress', name: 'progress', orderable: false, searchable: false },
            { data: 'due_date', name: 'due_date' },
            { data: 'budget', name: 'budget' },
            { 
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false,
                className: 'dt-nowrap'
            }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search..."
        },
        drawCallback: function() {
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
            
            // Adjust action button positioning on mobile
            if ($(window).width() <= 768) {
                $('.btn-group').each(function() {
                    const $group = $(this);
                    const $parentTd = $group.closest('td');
                    
                    // Make sure the parent cell has enough space
                    $parentTd.css({
                        'position': 'static',
                        'min-width': '200px',
                        'padding': '5px'
                    });
                    
                    // Adjust button group
                    $group.css({
                        'position': 'relative',
                        'z-index': '1050',
                        'background': '#fff',
                        'padding': '3px',
                        'border-radius': '5px',
                        'box-shadow': '0 2px 5px rgba(0,0,0,0.1)'
                    });
                });
            }
        }
    });
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select team members',
        allowClear: true
    });

    // Auto-hide success message after 5 seconds
    setTimeout(function () {
        $('.toastr-success').fadeOut('slow');
    }, 5000);
});