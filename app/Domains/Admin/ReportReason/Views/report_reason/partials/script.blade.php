<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>


{!! $dataTable->scripts() !!}

<script>

$(document).on('shown.bs.modal', '.modal', function () {
    $('.select2').select2({
        width: '100%',
        dropdownParent: $('.modal'),
        dropdownPosition: 'below',
        selectOnClose: false
    });

    $('.dropify').dropify();
    $('.dropify-errors-container').remove();
    // $('.dropify-wrapper').find('.dropify-clear').hide();
});

@can('report_reason_create')
    $(document).on("click", ".btnAddReportReason", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: "{{route('report-reasons.create')}}",
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddReportReason').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(response){
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                }
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });

    $(document).on('submit','#AddReportReasonForm', function(e) {
        e.preventDefault();
        pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: "{{route('report-reasons.store')}}",
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.success) {
                    $('#AddReportReason').modal('hide');
                    $('#report_reason-table').DataTable().ajax.reload(null, false);
                    toasterAlert('success',response.message);
                }
                else {
                    toasterAlert('error', response.error);
                }
            },
            error: function (response) {
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                } else {
                    var errorLabelTitle = '';
                    $.each(response.responseJSON.errors, function (key, item) {
                        var inputName = key.replace(/\.(\w+)/g, '[$1]');
                        errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;
                        const input = $(`[name='${inputName}']`);
                        input.after(errorLabelTitle);
                        // $("textarea[name='" + key + "']").after(errorLabelTitle);

                         $("#"+key).siblings('.select2').after(errorLabelTitle);
                    });
                }
            },
            complete: function(xhr){
                pageLoader('hide', true);
            }
        });
    }); 
@endcan

@can('report_reason_show')
    $(document).on("click", ".btnViewReportReason", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewReportReason').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(response){
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                }
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });
@endcan

@can('report_reason_edit')
    $(document).on("click", ".btnEditReportReason", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#editReportReason').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(response){
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                }
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });

    $(document).on('submit','#editReportReasonForm', function(e) {
        e.preventDefault();
       pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);

        var url = $(this).data('href');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.success) {
                    $('#editReportReason').modal('hide');
                    $('#report_reason-table').DataTable().ajax.reload(null, false);
                    toasterAlert('success',response.message);
                }
                else {
                    toasterAlert('error', response.error);
                }
            },
            error: function (response) {
                if(response.status === 400){
                    toasterAlert('error',response.responseJSON.error);
                } else if(response.status === 500){
                    toasterAlert('error', "{{trans('messages.error_message')}}")
                } else {
                    var errorLabelTitle = '';
                    $.each(response.responseJSON.errors, function (key, item) {
                        var inputName = key.replace(/\.(\w+)/g, '[$1]');
                        errorLabelTitle = '<span class="validation-error-block">'+item[0]+'</span>';
                        const input = $(`[name='${inputName}']`);
                        input.after(errorLabelTitle);
                        // $("input[name='" + key + "']").after(errorLabelTitle);
                        // $("textarea[name='" + key + "']").after(errorLabelTitle);

                        $("#"+key).siblings('.select2').after(errorLabelTitle);
                    });
                }
            },
            complete: function(xhr){
                pageLoader('hide', true);
            }
        });
    }); 
@endcan

@can('report_reason_delete')
    $(document).on("click",".deleteReportReasonBtn", function() {
        var url = $(this).data('href');
        Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.onceClickedRecordDeleted') }}",
            icon: "warning",
            showDenyButton: true,  
            //   showCancelButton: true,  
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",  
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
        })
        .then(function(result) {
            if (result.isConfirmed) {  
                pageLoader('show');
                $.ajax({
                    type: 'DELETE',
                    url: url,
                    dataType: 'json',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (response) {
                        if(response.success) {
                            $('#report_reason-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success',response.message);
                        }
                        else {
                            toasterAlert('error',response.error);
                        }
                    },
                    error: function(response){
                        if(response.status === 400){
                            toasterAlert('error',response.responseJSON.error);
                        } else if(response.status === 500){
                            toasterAlert('error', "{{trans('messages.error_message')}}")
                        }
                    },
                    complete: function(xhr){
                        pageLoader('hide');
                    }
                });
            }
        });
    });
@endcan

$(document).on("click", ".dropify-clear", function() {
    var imageId = $(this).prev('input').attr("id");
    if(imageId == 'report_reason_image') {
        $('#report_reason_image_check').val('true');
    }
});

</script>