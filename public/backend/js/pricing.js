$(function () {
    let deletePlanId = null;
    const planModal = new bootstrap.Modal(document.getElementById('pricingPlanModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewPlanModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // Initialize DataTable
    const table = $('#pricingPlansTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: {
            url: "/admin/pricing-plans",
            type: 'GET'
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'name', name: 'name'},
            {
                data: 'price',
                name: 'price',
                className: 'text-center',
                render: function(data, type, row) {
                    return data;
                }
            },
            {
                data: 'is_featured',
                name: 'is_featured',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data) {
                    return data ? '<span class="badge bg-warning">Featured</span>' : '';
                }
            },
            {
                data: 'is_active',
                name: 'is_active',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data) {
                    return data ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: 'created_at',
                name: 'created_at',
                render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        return moment(data).format('MMM D, YYYY h:mm A');
                    }
                    return data; // For sorting and other operations
                }
            },
            {
                data: 'id',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group">
                            <button class="btn btn-sm btn-info view-plan" data-id="${data}" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-primary edit-plan" data-id="${data}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-plan" data-id="${data}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>`;
                }
            }
        ],
        order: [[5, 'desc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search pricing plans...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        responsive: true,
        drawCallback: function(settings) {
            // Re-initialize tooltips after table redraw
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    function addFeatureRow(value=''){
        const id = 'feature_' + Math.random().toString(36).substr(2,9);
        $('#features-container').append(`
            <div class="input-group mb-2 feature-item" id="${id}">
                <input type="text" class="form-control" name="features[]" value="${value}" placeholder="Enter feature" required>
                <button class="btn btn-outline-danger remove-feature" type="button"><i class="fas fa-times"></i></button>
            </div>
        `);
    }

    $('#addFeature').click(addFeatureRow);
    $(document).on('click','.remove-feature',function(){ $(this).closest('.feature-item').remove(); });

    function resetForm(){
        $('#pricingPlanForm')[0].reset();
        $('#plan_id').val('');
        $('#features-container').empty();
        addFeatureRow();
        $('#is_active').prop('checked', true);
        $('#button_text').val('Get Started');
        $('#pricingPlanModalLabel').text('Add New Pricing Plan');
        $('#pricingPlanForm').attr('action', "/admin/pricing-plans");
        $('input[name="_method"]').remove();
    }

    $('#addPlanBtn').click(function(){ resetForm(); planModal.show(); });

    // Form submission handler
// Form submission handler
$('#pricingPlanForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const planId = $('#plan_id').val();
    let url, method;
    
    if (planId) {
        // For update
        url = `/admin/pricing-plans/${planId}`;
        method = 'PUT';
    } else {
        // For create
        url = "/admin/pricing-plans";
        method = 'POST';
    }
    
    // Add CSRF token
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    
    // For PUT/PATCH requests, we need to add _method to the form data
    if (method !== 'POST') {
        formData.append('_method', method);
        method = 'POST'; // The actual request will be POST with _method=PUT
    }
    
    // Collect features
    const features = [];
    $('input[name="features[]"]').each(function() {
        const value = $(this).val().trim();
        if (value) {
            features.push(value);
        }
    });
    
    // Clear existing features and add them with proper array format
    formData.delete('features');
    features.forEach((feature, index) => {
        formData.append(`features[${index}]`, feature);
    });
    
    // Add boolean values
    formData.set('is_featured', $('#is_featured').is(':checked') ? 1 : 0);
    formData.set('is_active', $('#is_active').is(':checked') ? 1 : 0);
    
    // Show loading state
    const submitBtn = $('#savePlanBtn');
    const originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
    
    $.ajax({
        url: url,
        type: method,
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                planModal.hide();
                toastr.success(response.message || 'Pricing plan saved successfully');
                table.ajax.reload();
            }
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                let errorMessage = '';
                Object.values(errors).forEach(error => {
                    if (Array.isArray(error)) {
                        errorMessage += error.join('\n') + '\n';
                    } else {
                        errorMessage += error + '\n';
                    }
                });
                toastr.error(errorMessage.trim());
            } else {
                toastr.error(xhr.responseJSON?.message || 'An error occurred. Please try again.');
            }
        },
        complete: function() {
            submitBtn.prop('disabled', false).html(originalText);
        }
    });
});

    // Delete plan
    $(document).on('click', '.delete-plan', function() {
        deletePlanId = $(this).data('id');
        const planName = $(this).closest('tr').find('td:eq(1)').text().trim() || 'this pricing plan';
        $('#deletePlanName').text(planName);
        deleteModal.show();
    });
    
    // Handle delete confirmation
    $('#confirmDeleteBtn').on('click', function() {
        if (!deletePlanId) return;
        
        const btn = $(this);
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> Deleting...');
        
        $.ajax({
            url: `/admin/pricing-plans/${deletePlanId}`,
            type: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                deleteModal.hide();
                if (response.success) {
                    toastr.success(response.message || 'Pricing plan deleted successfully');
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to delete pricing plan');
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
                deletePlanId = null;
            }
        });
    });

    // Edit plan
    $(document).on('click', '.edit-plan', function() {
        const planId = $(this).data('id');
        $.get(`/admin/pricing-plans/${planId}/edit`, function(response) {
            const plan = response.data;
            resetForm();
            
            $('#pricingPlanModalLabel').text('Edit Pricing Plan');
            $('#plan_id').val(plan.id);
            $('#name').val(plan.name);
            $('#price').val(plan.price);
            $('#period').val(plan.period);
            $('#description').val(plan.description || '');
            $('#button_text').val(plan.button_text || 'Get Started');
            $('#button_link').val(plan.button_link || '');
            $('#is_featured').prop('checked', plan.is_featured);
            $('#is_active').prop('checked', plan.is_active);
            $('#sort_order').val(plan.sort_order || 0);
            
            // Set features
            $('#features-container').empty();
            if (plan.features && plan.features.length > 0) {
                plan.features.forEach(feature => {
                    addFeatureRow(feature);
                });
            } else {
                addFeatureRow();
            }
            
            // Set form action and method
            const form = $('#pricingPlanForm');
            form.attr('action', `/admin/pricing-plans/${planId}`);
            if (!$('input[name="_method"]').length) {
                form.append('<input type="hidden" name="_method" value="PUT">');
            }
            
            planModal.show();
        }).fail(function() {
            toastr.error('Failed to load pricing plan data');
        });
    });

    // View plan
    $(document).on('click', '.view-plan', function() {
        const planId = $(this).data('id');
        $.get(`/admin/pricing-plans/${planId}`, function(response) {
            const plan = response.data;
            let featuresHtml = '';
            
            if (plan.features && plan.features.length > 0) {
                featuresHtml = '<ul class="list-unstyled text-start">';
                plan.features.forEach(feature => {
                    featuresHtml += `<li><i class="fas fa-check text-success me-2"></i>${feature}</li>`;
                });
                featuresHtml += '</ul>';
            } else {
                featuresHtml = '<p>No features available.</p>';
            }
            
            const modalContent = `
                <h3>${plan.name}</h3>
                <h4 class="text-primary my-3">$${parseFloat(plan.price).toFixed(2)}/${plan.period}</h4>
                <p class="text-muted mb-4">${plan.description || 'No description available.'}</p>
                <h5>Features:</h5>
                ${featuresHtml}
                <div class="mt-4">
                    <a href="${plan.button_link || '#'}" class="btn btn-primary">
                        ${plan.button_text || 'Get Started'}
                    </a>
                </div>
            `;
            
            $('#viewPlanContent').html(modalContent);
            viewModal.show();
        }).fail(function() {
            toastr.error('Failed to load pricing plan details');
        });
    });
});