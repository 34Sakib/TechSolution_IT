@extends('backend.layouts.master')

@section('title', 'Pricing Plans')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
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

    .feature-item { display: flex; align-items: center; margin-bottom: 10px; }
    .feature-item input { flex: 1; }
    .feature-item button { margin-left: 5px; }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Pricing Plans</h4>
            <button type="button" class="btn btn-primary" id="addPlanBtn">
                <i class="fas fa-plus"></i> Add New Plan
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="pricingPlansTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="pricingPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="pricingPlanModalLabel">Add New Pricing Plan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="pricingPlanForm" method="POST">
                @csrf
                <input type="hidden" id="plan_id" name="id">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Plan Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Billing Period *</label>
                            <select class="form-control" id="period" name="period" required>
                                <option value="month">Per Month</option>
                                <option value="year">Per Year</option>
                                <option value="week">Per Week</option>
                                <option value="day">Per Day</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Description</label>
                        <textarea id="description" name="description" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mt-3">
                        <label>Features *</label>
                        <div id="features-container"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addFeature">
                            <i class="fas fa-plus"></i> Add Feature
                        </button>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label for="button_text">Button Text *</label>
                            <input type="text" class="form-control" id="button_text" name="button_text" value="Get Started" required>
                        </div>
                        <div class="col-md-6">
                            <label for="button_link">Button Link</label>
                            <input type="url" class="form-control" id="button_link" name="button_link" placeholder="https://example.com/signup">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                            <label class="form-check-label" for="is_featured">Featured Plan</label>
                        </div>
                        <div class="col-md-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="col-md-4">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="savePlanBtn">Save Plan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Plan Details</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center" id="viewPlanContent"></div>

        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deletePlanName">this pricing plan</strong>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash-alt me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Moment.js for date formatting -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

<script>
$(function () {
    let deletePlanId = null;
    const planModal = new bootstrap.Modal(document.getElementById('pricingPlanModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewPlanModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // Initialize DataTable
    const table = $('#pricingPlansTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.pricing-plans.index') }}",
            type: 'GET'
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {
                data: 'price',
                name: 'price',
                render: function(data, type, row) {
                    return '$' + parseFloat(data).toFixed(2) + '/' + row.period;
                }
            },
            {
                data: 'is_featured',
                name: 'is_featured',
                render: function(data) {
                    return data ? '<span class="badge bg-warning">Featured</span>' : '';
                }
            },
            {
                data: 'is_active',
                name: 'is_active',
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
        $('#pricingPlanForm').attr('action', "{{ route('admin.pricing-plans.store') }}");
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
        url = "{{ route('admin.pricing-plans.store') }}";
        method = 'POST';
    }
    
    // Add CSRF token
    formData.append('_token', '{{ csrf_token() }}');
    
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
                _token: '{{ csrf_token() }}'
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
</script>
@endpush
