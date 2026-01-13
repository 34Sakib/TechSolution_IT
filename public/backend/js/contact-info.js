$(document).ready(function() {
    const createModal = new bootstrap.Modal(document.getElementById('createModal'));
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    let deleteUrl = "";

    // Initialize DataTable
    let table = $('#contactInfoTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/contact-information",
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'type' },
            { data: 'value' },
            { data: 'link', render: data => data ? `<a href="${data}" target="_blank">${data.length > 30 ? data.substring(0,30)+'...' : data}</a>` : 'N/A' },
            { data: 'icon', render: data => data ? `<i class="${data}"></i> ${data}` : 'N/A' },
            { data: 'status', orderable: false, searchable: false,
              render: data => data == 1 ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'
            },
            { data: 'action', orderable: false, searchable: false, className: 'text-center' },
        ],
        order: [[0,'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search contact information...",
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

    // CREATE
    $("#createForm").submit(function(e){
        e.preventDefault();
        let $form = $(this);
        let $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');
        $.ajax({
            url: "/admin/contact-information",
            method: "POST",
            data: $form.serialize(),
            success: function(res){
                toastr.success(res.message);
                $form[0].reset();
                $('#create_is_active').prop('checked', true);
                createModal.hide();
                table.ajax.reload();
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Error occurred');
            },
            complete: function(){ $btn.prop('disabled', false).text('Save'); }
        });
    });

    // LOAD EDIT DATA
    $(document).on('click','.edit-btn',function(){
        let url = $(this).data('url');
        $.get(url,function(data){
            $("#edit_id").val(data.id);
            $("#edit_type").val(data.type);
            $("#edit_value").val(data.value);
            $("#edit_icon").val(data.icon);
            $("#edit_link").val(data.link);
            $("#edit_order").val(data.order);
            $("#edit_is_active").prop('checked', data.is_active == 1);
            editModal.show();
        });
    });

    // UPDATE
    $("#editForm").submit(function(e){
        e.preventDefault();
        let id = $("#edit_id").val();
        let url = "/admin/contact-information/"+id;
        let $form = $(this);
        let $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true).text('Updating...');
        
        // Add _method and CSRF token to form data
        let formData = $form.serialize() + '&_method=PUT&_token=' + $('meta[name="csrf-token"]').attr('content');
        
        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            success: function(res){
                toastr.success(res.message);
                editModal.hide();
                table.ajax.reload();
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Error occurred');
            },
            complete: function(){ $btn.prop('disabled', false).text('Update'); }
        });
    });

    // VIEW
    $(document).on('click','.view-btn',function(){
        let url = $(this).data('url');
        $.get(url,function(d){
            $("#viewContent").html(`
                <p><strong>Type:</strong> ${d.type}</p>
                <p><strong>Value:</strong> ${d.value}</p>
                <p><strong>Link:</strong> ${d.link ? `<a href="${d.link}" target="_blank">${d.link}</a>` : 'N/A'}</p>
                <p><strong>Icon:</strong> ${d.icon ? `<i class="${d.icon}"></i> (${d.icon})` : 'N/A'}</p>
                <p><strong>Order:</strong> ${d.order}</p>
                <p><strong>Status:</strong> ${d.is_active ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'}</p>
            `);
            viewModal.show();
        });
    });

    // DELETE
    $(document).on('click','.delete-btn',function(){
        deleteUrl = $(this).data('url');
        deleteModal.show();
    });

    $("#confirmDelete").click(function(){
        $.ajax({
            url: deleteUrl,
            method: "DELETE",
            data: {_token: $('meta[name="csrf-token"]').attr('content')},
            success: function(res){
                toastr.success(res.message);
                deleteModal.hide();
                table.ajax.reload();
            },
            error: function(){ toastr.error('Delete failed'); }
        });
    });

});