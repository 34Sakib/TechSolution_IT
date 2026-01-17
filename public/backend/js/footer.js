$(function(){

    const footerModal = new bootstrap.Modal(document.getElementById('footerModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewFooterModal'));

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const table = $('#footerTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: "/admin/footer-settings",
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false, className: 'text-center' },
            { data: 'company_name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'action', orderable:false, searchable:false, className: 'text-center' }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search footer settings...",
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

    // Create
    $('#addFooterBtn').click(function(){
        $('#footerForm')[0].reset();
        $('#formMethod').val('POST');
        $('#footerModalLabel').text('Add Footer Info');
        footerModal.show();
    });

    // Save
    $('#footerForm').submit(function(e){
        e.preventDefault();

        let id = $('#footer_id').val();
        let method = $('#formMethod').val();

        let url = method === 'POST'
            ? "/admin/footer-settings"
            : `/admin/footer-settings/${id}`;

        let formData = new FormData(this);
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    footerModal.hide();
                    table.ajax.reload();
                } else {
                    toastr.error(res.message);
                }
            }
        });
    });

    // Edit
    $(document).on('click', '.edit-footer', function(){
        let id = $(this).data('id');

        $.get(`/admin/footer-settings/${id}/edit`, function(res){
            if(res.success){
                let f = res.data;

                $('#footer_id').val(f.id);
                $('#company_name').val(f.company_name);
                $('#description').val(f.description);
                $('#facebook_url').val(f.facebook_url);
                $('#twitter_url').val(f.twitter_url);
                $('#linkedin_url').val(f.linkedin_url);
                $('#instagram_url').val(f.instagram_url);
                $('#youtube_url').val(f.youtube_url);
                $('#address').val(f.address);
                $('#phone').val(f.phone);
                $('#email').val(f.email);

                $('#formMethod').val('PUT');
                $('#footerModalLabel').text('Edit Footer');
                footerModal.show();
            }
        });
    });

    // View
    $(document).on('click', '.view-footer', function(){
        let id = $(this).data('id');

        $.get(`/admin/footer-settings/${id}`, function(res){
            if(res.success){
                let f = res.data;

                let html = `
                    <p><strong>Company:</strong> ${f.company_name}</p>
                    ${f.logo ? `<p><strong>Logo:</strong><br><img src="/${f.logo}" alt="Company Logo" style="max-height: 80px;" class="img-thumbnail"></p>` : ''}
                    <p><strong>Description:</strong> ${f.description ?? ''}</p>
                    <p><strong>Facebook:</strong> ${f.facebook_url}</p>
                    <p><strong>Twitter:</strong> ${f.twitter_url}</p>
                    <p><strong>LinkedIn:</strong> ${f.linkedin_url}</p>
                    <p><strong>Instagram:</strong> ${f.instagram_url}</p>
                    <p><strong>YouTube:</strong> ${f.youtube_url}</p>
                    <p><strong>Address:</strong> ${f.address}</p>
                    <p><strong>Phone:</strong> ${f.phone}</p>
                    <p><strong>Email:</strong> ${f.email}</p>
                `;

                $('#viewFooterContent').html(html);
                viewModal.show();
            }
        });
    });

});