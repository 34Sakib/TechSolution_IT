$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const table = $('#testimonialTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.testimonialConfig.routes.index,
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'image', orderable:false, searchable:false },
            { data: 'client_name' },
            { data: 'company' },
            { data: 'rating' },
            { data: 'is_active', orderable:false, searchable:false },
            { data: 'action', orderable:false, searchable:false }
        ],
        responsive: true
    });

    const modal = new bootstrap.Modal(document.getElementById('testimonialModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewTestimonialModal'));

    $('#addBtn').click(() => {
        $('#testimonialForm')[0].reset();
        $('#testimonialId').val('');
        $('#testimonialModalLabel').text('Add Testimonial');
        $('#imagePreview').html('');
        modal.show();
    });

    $(document).on('click', '.edit-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/testimonials/${id}/edit`, res => {
            $('#testimonialModalLabel').text('Edit Testimonial');
            $('#testimonialId').val(res.id);
            $('#client_name').val(res.client_name);
            $('#client_position').val(res.client_position);
            $('#company').val(res.company);
            $('#content').val(res.content);
            $('#rating').val(res.rating);
            $('#sort_order').val(res.sort_order);
            $('#is_featured').prop('checked', res.is_featured);
            $('#is_active').prop('checked', res.is_active);
            if(res.image){
                const img = `${window.testimonialConfig.storage}/${res.image}`;
                $('#imagePreview').html(`<img src="${img}" width="100" class="mt-2 rounded">`);
            } else {
                $('#imagePreview').html('');
            }
            modal.show();
        });
    });

    $('#testimonialForm').on('submit', function(e){
        e.preventDefault();
        const id = $('#testimonialId').val();
        const formData = new FormData(this);
        formData.append('is_featured', $('#is_featured').is(':checked') ? 1 : 0);
        formData.append('is_active', $('#is_active').is(':checked') ? 1 : 0);
        if(id) formData.append('_method', 'PUT');

        $.ajax({
            url: id ? `/admin/testimonials/${id}` : window.testimonialConfig.routes.store,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                toastr.success(res.message);
                modal.hide();
                table.ajax.reload();
            },
            error: xhr => toastr.error('Error saving data')
        });
    });

    $(document).on('click', '.delete-btn', function(){
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Delete this testimonial?',
            text: 'This action cannot be undone.',
            icon: false,
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            customClass: {
                popup: 'swal2-sm',
                confirmButton: 'btn btn-sm btn-danger',
                cancelButton: 'btn btn-sm btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/testimonials/${id}`,
                    type: 'POST',
                    data: { _method:'DELETE' },
                    success: res => {
                        Swal.fire({
                            title: 'Deleted!',
                            text: res.message || 'Testimonial deleted successfully',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        table.ajax.reload();
                    },
                    error: () => {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to delete testimonial',
                            icon: 'error',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    });

    // View Testimonial like Services Modal
    $(document).on('click', '.view-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/testimonials/${id}`, res => {
            if(res.success){
                const t = res.data;
                let imgHtml = t.image ? `<img src="${window.testimonialConfig.storage}/${t.image}" width="120" class="rounded mb-2">` : '';
                const html = `
                    <div class="text-center mb-3">${imgHtml}</div>
                    <p><strong>Client Name:</strong> ${t.client_name}</p>
                    <p><strong>Position:</strong> ${t.client_position || 'N/A'}</p>
                    <p><strong>Company:</strong> ${t.company || 'N/A'}</p>
                    <p><strong>Rating:</strong> ${t.rating}</p>
                    <p><strong>Featured:</strong> ${t.is_featured ? 'Yes' : 'No'}</p>
                    <p><strong>Status:</strong> ${t.is_active ? 'Active' : 'Inactive'}</p>
                    <p><strong>Content:</strong><br>${t.content}</p>
                `;
                $('#viewTestimonialContent').html(html);
                viewModal.show();
            } else {
                toastr.error(res.message || 'Failed to load testimonial details');
            }
        });
    });
});