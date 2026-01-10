$(function() {

    let deleteId = null;

    const benefitModal = new bootstrap.Modal(document.getElementById('benefitModal'));
    const viewBenefitModal = new bootstrap.Modal(document.getElementById('viewBenefitModal'));
    const deleteBenefitModal = new bootstrap.Modal(document.getElementById('deleteBenefitModal'));

    let table = $('#benefits-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/benefits",
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false},
            { data: 'title'},
            { data: 'icon', render: d => d ? `<i class="${d} fs-4"></i>` : '' },
            { data: 'is_active', render: d => d ? `<span class="badge bg-success badge-status">Active</span>` : `<span class="badge bg-secondary badge-status">Inactive</span>` },
            { data: 'order'},
            { data: 'action', orderable: false, searchable: false },
        ]
    });

    // Reset modal
    $('#benefitModal').on('hidden.bs.modal', function () {
        $('#benefitForm')[0].reset();
        $('#benefit_id').val('');
        $('#benefitModalLabel').text('Add Benefit');
    });

    // Save
    $('#benefitForm').submit(function(e){
        e.preventDefault();

        const formData = $(this).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
        
        $.post("/admin/benefits", formData, function(res){
            toastr.success(res.success);
            table.ajax.reload();
            benefitModal.hide();
        }).fail(function(xhr){
            $.each(xhr.responseJSON.errors, (k, v) => toastr.error(v[0]));
        });
    });

    // View
    $(document).on('click', '.viewBtn', function(){
        let id = $(this).data('id');

        $.get(`/admin/benefits/${id}`, function(data){

            $('#view_title').text(data.title);
            $('#view_description').text(data.description || 'N/A');
            $('#view_icon').attr('class', data.icon);
            $('#view_icon_text').text(data.icon || 'N/A');

            $('#view_status').html(
                data.is_active
                ? '<span class="badge bg-success badge-status">Active</span>'
                : '<span class="badge bg-secondary badge-status">Inactive</span>'
            );

            $('#view_order').text(data.order);

            viewBenefitModal.show();
        });
    });

    // Edit
    $(document).on('click', '.editBtn', function(){
        let id = $(this).data('id');

        $.get(`/admin/benefits/${id}`, function(data){

            $('#benefitModalLabel').text('Edit Benefit');

            $('#benefit_id').val(data.id);
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#icon').val(data.icon);
            $('#is_active').prop('checked', data.is_active);
            $('#order').val(data.order);

            benefitModal.show();
        });
    });

    // DELETE (modal confirm)
    $(document).on('click', '.deleteBtn', function(){
        deleteId = $(this).data('id');
        deleteBenefitModal.show();
    });

    $('#confirmDeleteBtn').click(function(){
        $.ajax({
            url: `/admin/benefits/${deleteId}`,
            type: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(res){
                toastr.success(res.success);
                table.ajax.reload();
            },
            error: function(){
                toastr.error("Failed to delete item.");
            },
            complete: function(){
                deleteBenefitModal.hide();
                deleteId = null;
            }
        });
    });

});