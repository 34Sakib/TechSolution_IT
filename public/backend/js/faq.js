$(document).ready(function() {
    const faqModal = new bootstrap.Modal(document.getElementById('faqModal'));
    const viewFaqModal = new bootstrap.Modal(document.getElementById('viewFaqModal'));
    const deleteFaqModal = new bootstrap.Modal(document.getElementById('deleteFaqModal'));
    let deleteId = null;

    const table = $('#faqsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/faqs",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'question', name: 'question'},
            {data: 'display_order', name: 'display_order'},
            {data: 'status', orderable: false, searchable: false, render: data => data ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'},
            {data: 'action', orderable: false, searchable: false}
        ],
        order: [[2, 'asc']],
    });

    // Add FAQ
    $('#addFaqBtn').click(() => {
        $('#faqForm')[0].reset();
        $('#formMethod').val('POST');
        $('#faq_id').val('');
        $('#faqModalLabel').text('Add New FAQ');
        $('#saveFaqBtn').text('Save Changes');
        $('.invalid-feedback').text('');
        faqModal.show();
    });

    // Edit FAQ
    $(document).on('click', '.editBtn', function() {
        const id = $(this).data('id');
        $.get(`/admin/faqs/${id}`, res => {
            $('#faq_id').val(res.id);
            $('#question').val(res.question);
            $('#answer').val(res.answer);
            $('#display_order').val(res.display_order);
            $('#status').prop('checked', res.status == 1);
            $('#formMethod').val('PUT');
            $('#faqModalLabel').text('Edit FAQ');
            $('#saveFaqBtn').text('Update FAQ');
            faqModal.show();
        });
    });

    // View FAQ
    $(document).on('click', '.viewBtn', function() {
        const id = $(this).data('id');
        $.get(`/admin/faqs/${id}`, res => {
            let html = `<p><strong>Question:</strong> ${res.question}</p>
                        <p><strong>Answer:</strong><br>${res.answer.replace(/\n/g,'<br>')}</p>
                        <p><strong>Display Order:</strong> ${res.display_order}</p>
                        <p><strong>Status:</strong> ${res.status ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'}</p>`;
            $('#viewFaqContent').html(html);
            viewFaqModal.show();
        });
    });

    // Delete FAQ
    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        deleteFaqModal.show();
    });

    $('#confirmDeleteBtn').click(function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        $.ajax({
            url: `/admin/faqs/${deleteId}`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {_method: 'DELETE'},
            success: function(res) {
                toastr.success(res.message);
                table.ajax.reload();
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to delete FAQ');
            },
            complete: function() {
                deleteFaqModal.hide();
                deleteId = null;
            }
        });
    });

    // Submit Add/Edit form
    $('#faqForm').submit(function(e) {
        e.preventDefault();
        let id = $('#faq_id').val();
        let method = $('#formMethod').val();
        let url = method === 'PUT' ? `/admin/faqs/${id}` : '/admin/faqs';
        let formData = new FormData(this);
        if (method === 'PUT') formData.append('_method','PUT');

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if(res.status) {
                    toastr.success(res.message);
                    if (method === 'PUT') {
                        // For edit, redirect to index page
                        window.location.href = "/admin/faqs";
                    } else {
                        // For create, just reload table and close modal
                        table.ajax.reload();
                        faqModal.hide();
                    }
                } else {
                    toastr.error(res.message);
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(field,msg){
                        $(`#${field}`).addClass('is-invalid').next('.invalid-feedback').text(msg[0]);
                    });
                } else toastr.error('An error occurred');
            }
        });
    });
});