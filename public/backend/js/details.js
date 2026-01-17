$(function() {

    // DataTable Init
    let table = $('#serviceDetailTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/service-details/data",
        order: [[4, 'asc']],
        columns: [
            {data:'DT_RowIndex', orderable:false, searchable:false},
            {data:'service_name'},
            {data:'title'},
            {data:'is_active'},
            {data:'display_order'},
            {data:'action', orderable:false, searchable:false},
        ]
    });


    // Initialize Select2 with proper configuration
    function initializeSelect2() {
        // Initialize technologies select2 if not already initialized
        if (!$('#technologies').hasClass('select2-hidden-accessible')) {
            $('#technologies').select2({
                tags: true,
                tokenSeparators: [',', ' '],
                width: '100%',
                placeholder: 'Add technologies...',
                allowClear: true
            });
        }
    }
    
    // Safe destroy function for Select2
    function safeDestroySelect2(selector) {
        try {
            const $el = $(selector);
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            // Remove any leftover select2 containers
            $('.select2-container').remove();
            // Reset the select element
            $el.removeClass('select2-hidden-accessible').removeAttr('data-select2-id');
            $el.next('.select2-container').remove();
        } catch (e) {
            console.warn('Error destroying Select2:', e);
        }
    }
    
    // Initialize on document ready
    $(document).ready(function() {
        initializeSelect2();
        
        // Reinitialize when modal is shown
        $('#serviceDetailModal').on('shown.bs.modal', function() {
            safeDestroySelect2('#technologies');
            initializeSelect2();
        });
    });


    // CKEditor Init
    let editor;

    function loadEditor() {
        return new Promise((resolve) => {
            if (editor) {
                editor.destroy().then(() => {
                    createEditor().then(resolve);
                });
            } else {
                createEditor().then(resolve);
            }
        });
    }

    function createEditor() {
        return ClassicEditor.create(document.querySelector('#description'), {
            toolbar: ['heading', '|', 'bold','italic','link','bulletedList','numberedList','undo','redo']
        }).then(ed => {
            editor = ed;
            return editor;
        });
    }


    // Add Button Click
    $('#addBtn').click(() => {
        $('#serviceDetailForm')[0].reset();
        $('#id').val('');
        
        // Load available services that don't have details yet
        $.ajax({
            url: '/admin/service-details/available-services',
            method: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    const services = response.data;
                    const $serviceSelect = $('#service_id');
                    
                    // Clear existing options
                    $serviceSelect.empty().append('<option value="">Select Service</option>');
                    
                    // Add available services to the dropdown
                    if (services.length > 0) {
                        services.forEach(service => {
                            $serviceSelect.append(
                                $('<option>', {
                                    value: service.id,
                                    text: service.title
                                })
                            );
                        });
                        // Hide warning message
                        $('.alert-warning').addClass('d-none');
                    } else {
                        // No available services
                        $('.alert-warning').removeClass('d-none');
                    }
                } else {
                    toastr.error('Failed to load available services');
                }
            },
            error: function(xhr) {
                console.error('Error loading available services:', xhr.status, xhr.responseText);
                if (xhr.status === 401) {
                    toastr.error('Please login to access this feature');
                } else if (xhr.status === 403) {
                    toastr.error('You do not have permission to access this feature');
                } else if (xhr.status === 404) {
                    toastr.error('Service endpoint not found. Please check the route configuration.');
                } else {
                    toastr.error('Error loading available services: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            }
        });
        
        // Reset other fields
        $('#features').val('');
        $('.select2').val(null).trigger('change');
        $('#modalTitle').text('Add New Service Detail');
        
        loadEditor().then(() => {
            editor.setData('');
            new bootstrap.Modal('#serviceDetailModal').show();
        });
    });


    // Image Preview
    $('#featured_image').change(function() {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => $('#imagePreview').html(`<img src="${e.target.result}">`);
        reader.readAsDataURL(file);
    });


    // Generate Slug
    $('#generateSlug').click(function() {
        $.post("/admin/service-details/generate-slug",
        {
            title: $('#title').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        res => $('#slug').val(res.slug));
    });


    // Save Form
    $('#serviceDetailForm').submit(function(e) {
        e.preventDefault();

        // Reset form validation
        $('.is-invalid').removeClass('is-invalid');
        
        // Update the textarea with CKEditor content
        let hasError = false;
        if (editor) {
            const editorContent = editor.getData().trim();
            $('#description').val(editorContent);
            
            // Check if description is empty
            if (editorContent === '') {
                $('#description').addClass('is-invalid');
                toastr.error('Description is required');
                hasError = true;
            }
        } else {
            // Fallback if editor is not initialized
            const description = $('#description').val().trim();
            if (description === '') {
                $('#description').addClass('is-invalid');
                toastr.error('Description is required');
                hasError = true;
            }
        }
        
        if (hasError) {
            return false;
        }

        const id = $('#id').val();
        const url = id ? `/admin/service-details/${id}` : `/admin/service-details`;
        
        // Get form data
        const formData = new FormData(this);
        
        // Debug: Check what service_id elements exist
        console.log('Service ID elements found:');
        console.log('Select element:', $('#service_id').length);
        console.log('Hidden input:', $('input[name="service_id"]').length);
        console.log('Current select value:', $('#service_id').val());
        console.log('Current hidden input value:', $('input[name="service_id"]').val());
        
        // Validate service_id is present and not empty
        const serviceId = $('#service_id').val();
        console.log('Final serviceId:', serviceId);
        
        if (!serviceId || serviceId === '') {
            toastr.error('Please select a service');
            $('#service_id').addClass('is-invalid');
            return false;
        }
        
        // Remove invalid class if validation passes
        $('#service_id').removeClass('is-invalid');
        
        // Ensure service_id is properly set
        if (serviceId) {
            formData.set('service_id', serviceId);
        }
        
        // Handle the is_active checkbox properly
        const isActive = $('#is_active').is(':checked');
        formData.set('is_active', isActive ? '1' : '0');
        
        // Get features from textarea and technologies from Select2
        const featuresText = $('#features').val().trim();
        const features = featuresText ? featuresText.split('\n').map(f => f.trim()).filter(f => f !== '') : [];
        const technologies = $('#technologies').select2('data').map(item => item.text).filter(text => text.trim() !== '');
        
        // Remove existing values to avoid duplicates
        formData.delete('features');
        formData.delete('technologies');
        formData.delete('features[]');
        formData.delete('technologies[]');
        
        // Add the selected values as arrays only if they exist
        if (features.length > 0) {
            features.forEach(feature => formData.append('features[]', feature));
        }
        if (technologies.length > 0) {
            technologies.forEach(tech => formData.append('technologies[]', tech));
        }
        
        // Add method for update
        if (id) {
            formData.append('_method', 'PUT');
        }

        // Remove required attribute to prevent HTML5 validation
        $('#description').removeAttr('required');

        $('#saveBtn').html(`<span class="spinner-border spinner-border-sm"></span> Saving...`).prop('disabled', true);

        // Debug: Log form data before sending
        console.log('Form data being sent:');
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }
        
        // Debug: Check if required fields are present
        console.log('Service ID:', formData.get('service_id'));
        console.log('Title:', formData.get('title'));
        console.log('Slug:', formData.get('slug'));
        console.log('Description:', formData.get('description'));

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                toastr.success(res.message);
                $('#serviceDetailModal').modal('hide');
                table.ajax.reload();
            },
            error: function(xhr) {
                console.log('=== AJAX ERROR DEBUG ===');
                console.log('XHR Status:', xhr.status);
                console.log('XHR Response Text:', xhr.responseText);
                console.log('Response JSON:', xhr.responseJSON);
                console.log('Form data that was sent:');
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }
                
                let message = 'An error occurred';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    console.log('Validation errors:', errors);
                    // Show each error separately for better debugging
                    Object.keys(errors).forEach(key => {
                        console.log(`Field "${key}" error:`, errors[key]);
                    });
                    message = Object.values(errors).flat().join('\n');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                toastr.error(message);
            },
            complete: () => {
                $('#saveBtn').html("Save").prop('disabled', false);
                // Re-add required attribute
                $('#description').attr('required', 'required');
            }
        });
    });


    // Edit
    $(document).on('click', '.editBtn', function() {
        const serviceDetailId = $(this).data('id');
        console.log('Editing service detail ID:', serviceDetailId);

        $.get(`/admin/service-details/${serviceDetailId}/edit`, res => {
            console.log('Received data from server:', res);
            const d = res.data;
            console.log('Features data:', d.features, 'Type:', typeof d.features);
            console.log('Technologies data:', d.technologies, 'Type:', typeof d.technologies);

            $('#id').val(d.id);
            
            // Ensure we have a proper select element for service_id when editing
            if ($('#service_id').length === 0) {
                // If no select element exists, convert the hidden input setup to a select
                const $hiddenInput = $('input[name="service_id"]');
                const $disabledSelect = $('select:disabled');
                
                if ($hiddenInput.length > 0 && $disabledSelect.length > 0) {
                    // Replace the disabled select with an enabled one
                    $disabledSelect.prop('disabled', false).attr('id', 'service_id').attr('name', 'service_id');
                    $hiddenInput.remove();
                }
            }
            
            // Load all services and populate the dropdown
            $.get('/admin/services', function(response) {
                // Assuming this returns a list of services, we need to populate the dropdown
                // For now, let's at least set the current service value
                $('#service_id').val(d.service_id);
                console.log('Set service_id to:', d.service_id, 'Current value:', $('#service_id').val());
                
                // If the dropdown is empty, add the current service as an option
                if ($('#service_id option').length === 1) { // Only has the default "Select Service" option
                    const serviceName = d.service && d.service.title ? d.service.title : (d.title || 'Current Service');
                    $('#service_id').append(`<option value="${d.service_id}" selected>${serviceName}</option>`);
                }
            }).fail(function() {
                // Fallback: just set the value and add current service as option
                $('#service_id').val(d.service_id);
                if ($('#service_id option').length === 1) {
                    const serviceName = d.service && d.service.title ? d.service.title : (d.title || 'Current Service');
                    $('#service_id').append(`<option value="${d.service_id}" selected>${serviceName}</option>`);
                }
                console.log('Set service_id to:', d.service_id, 'Current value:', $('#service_id').val());
            });
            
            $('#title').val(d.title);
            $('#slug').val(d.slug);
            $('#short_description').val(d.short_description);
            $('#display_order').val(d.display_order);
            $('#is_active').prop('checked', d.is_active);

            $('#meta_title').val(d.meta_title);
            $('#meta_description').val(d.meta_description);
            $('#meta_keywords').val(d.meta_keywords);

            // Handle features and technologies (ensure they are arrays)
            let features = [];
            let technologies = [];
            
            try {
                console.log('Raw features before processing:', d.features);
                console.log('Raw technologies before processing:', d.technologies);
                
                // Handle features
                if (Array.isArray(d.features)) {
                    features = d.features;
                } else if (typeof d.features === 'string') {
                    try {
                        features = JSON.parse(d.features);
                        if (!Array.isArray(features)) {
                            console.warn('Parsed features is not an array, converting to array');
                            features = [d.features];
                        }
                    } catch (e) {
                        console.warn('Failed to parse features as JSON, using as single value');
                        features = d.features ? [d.features] : [];
                    }
                } else if (d.features) {
                    features = [d.features];
                }

                // Handle technologies
                if (Array.isArray(d.technologies)) {
                    technologies = d.technologies;
                } else if (typeof d.technologies === 'string') {
                    try {
                        technologies = JSON.parse(d.technologies);
                        if (!Array.isArray(technologies)) {
                            console.warn('Parsed technologies is not an array, converting to array');
                            technologies = [d.technologies];
                        }
                    } catch (e) {
                        console.warn('Failed to parse technologies as JSON, using as single value');
                        technologies = d.technologies ? [d.technologies] : [];
                    }
                } else if (d.technologies) {
                    technologies = [d.technologies];
                }
                
                console.log('Processed features:', features);
                console.log('Processed technologies:', technologies);
                
            } catch (e) {
                console.error('Error parsing features/technologies:', e, e.stack);
                features = [];
                technologies = [];
            }
            
            // Safely destroy existing Select2 instances
            safeDestroySelect2('#technologies');
            
            // Set features as textarea content (join with newlines)
            if (features && features.length > 0) {
                $('#features').val(features.join('\n'));
            } else {
                $('#features').val('');
            }
            
            // Reinitialize Select2 for technologies with the new data
            const $technologies = $('#technologies');
            $technologies.select2({
                tags: true,
                tokenSeparators: [',', ' '],
                width: '100%',
                placeholder: 'Add technologies...',
                allowClear: true,
                data: technologies.map(tech => ({id: tech, text: tech}))
            });
            
            // Set the values if any exist
            if (technologies && technologies.length > 0) {
                $technologies.val(technologies).trigger('change');
            }

            // Handle featured image
            if (d.featured_image) {
                $('#imagePreview').html(`<img src="/${d.featured_image}">`);
            } else {
                $('#imagePreview').html('');
            }

            // Initialize CKEditor before setting data
            if (typeof editor === 'undefined') {
                loadEditor().then(() => {
                    if (editor) editor.setData(d.description || '');
                });
            } else {
                editor.setData(d.description || '');
            }

            $('#modalTitle').text("Edit Service Detail");
            new bootstrap.Modal('#serviceDetailModal').show();
        });
    });


    // View
    $(document).on('click', '.viewBtn', function() {

        $.get(`/admin/service-details/${$(this).data('id')}`, res => {

            const d = res.data;

            let html = `
                <div class="row g-3">
                    <div class="col-md-6">
                        <p><b>Service:</b> ${d.service?.title}</p>
                        <p><b>Title:</b> ${d.title}</p>
                        <p><b>Slug:</b> ${d.slug}</p>
                        <p><b>Status:</b> <span class="badge ${d.is_active ? 'bg-success' : 'bg-danger'}">${d.is_active ? 'Active' : 'Inactive'}</span></p>
                        <p><b>Order:</b> ${d.display_order}</p>
                    </div>

                    <div class="col-md-6 text-center">
                        ${d.featured_image ? `<img src="/${d.featured_image}" class="img-fluid rounded" style="max-height:200px">` : ''}
                    </div>

                    <div class="col-12">
                        <h6>Short Description</h6>
                        <p>${d.short_description ?? ''}</p>

                        <h6>Description</h6>
                        <div class="border p-3">${d.description}</div>

                        <h6 class="mt-3">Features</h6>
                        <ul>${Array.isArray(d.features) ? d.features.map(f => `<li>${f}</li>`).join('') : (d.features ? JSON.parse(d.features).map(f => `<li>${f}</li>`).join('') : '')}</ul>

                        <h6 class="mt-3">Technologies</h6>
                        <p>${Array.isArray(d.technologies) ? d.technologies.map(t => `<span class="badge bg-primary me-1">${t}</span>`).join('') : (d.technologies ? JSON.parse(d.technologies).map(t => `<span class="badge bg-primary me-1">${t}</span>`).join('') : '')}</p>

                        <h6 class="mt-3">SEO</h6>
                        <p><b>Meta Title:</b> ${d.meta_title}</p>
                        <p><b>Meta Description:</b> ${d.meta_description}</p>
                        <p><b>Meta Keywords:</b> ${d.meta_keywords}</p>
                    </div>
                </div>
            `;

            $('#viewContent').html(html);
            new bootstrap.Modal('#viewModal').show();
        });
    });


    // Delete
    let deleteId;

    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        $('#deleteServiceName').text($(this).data('name'));
        new bootstrap.Modal('#deleteModal').show();
    });

    $('#confirmDeleteBtn').click(function() {
        $.post(`/admin/service-details/${deleteId}`, {
            _token: $('meta[name="csrf-token"]').attr('content'),
            _method: 'DELETE'
        }, res => {
            toastr.success(res.message);
            table.ajax.reload();
            $('#deleteModal').modal('hide');
        });
    });
});