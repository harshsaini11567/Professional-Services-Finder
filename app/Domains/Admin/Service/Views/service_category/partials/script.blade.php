<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>


{!! $dataTable->scripts() !!}

<script>

$(document).on('shown.bs.modal', '.modal', function () {
    // $('.select2').select2({
    //     width: '100%',
    //     dropdownParent: $('.modal'),
    //     dropdownPosition: 'below',
    //     selectOnClose: false
    // });
    const $modal = $(this);
    $modal.find('.select2').each(function () {
        const $select = $(this);
        // Prevent double initialization
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            width: '100%',
            dropdownParent: $('.modal-body'),
            dropdownPosition: 'below',
            selectOnClose: false,
        });
    });
    $('.dropify').dropify();
    $('.dropify-errors-container').remove();
    // $('.dropify-wrapper').find('.dropify-clear').hide();
});

@can('service_category_create')
    $(document).on("click", ".btnAddServiceCategory", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: "{{route('service-categories.create')}}",
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddServiceCategory').modal('show');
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

    $(document).on('submit','#AddServiceCategoryForm', function(e) {
        e.preventDefault();
        pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: "{{route('service-categories.store')}}",
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.success) {
                    $('#AddServiceCategory').modal('hide');
                    $('#service_category-table').DataTable().ajax.reload(null, false);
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
                }else if(response.status === 422){
                    $.each(response.responseJSON.errors, function (key, item) {
                        var inputName = key.replace(/\.(\w+)/g, '[$1]');
                        var errorLabel = $('<span class="validation-error-block" style="color:red;">'+item[0]+'</span>');

                        const input = $(`[name='${inputName}']`);
                        input.after(errorLabel);
                          if(input.hasClass('dropify')){
                            const dr = input.data('dropify');
                            if(dr){
                                dr.resetPreview();
                                dr.clearElement();
                            }
                        }

                        setTimeout(function(){
                            errorLabel.fadeOut(300, function(){
                                $(this).remove();
                            });
                        }, 3000);
                    });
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

@can('service_category_show')
    $(document).on("click", ".btnViewServiceCategory", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewServiceCategory').modal('show');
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

@can('service_category_edit')
    $(document).on("click", ".btnEditServiceCategory", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#editServiceCategory').modal('show');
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

    $(document).on('submit','#editServiceCategoryForm', function(e) {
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
                    $('#editServiceCategory').modal('hide');
                    $('#service_category-table').DataTable().ajax.reload(null, false);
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
                } else if(response.status === 422){
                    $.each(response.responseJSON.errors, function (key, item) {
                        var inputName = key.replace(/\.(\w+)/g, '[$1]');
                        var errorLabel = $('<span class="validation-error-block" style="color:red;">'+item[0]+'</span>');

                        const input = $(`[name='${inputName}']`);
                        input.after(errorLabel);
                          if(input.hasClass('dropify')){
                            const dr = input.data('dropify');
                            if(dr){
                                dr.resetPreview();
                                dr.clearElement();
                            }
                        }

                        setTimeout(function(){
                            errorLabel.fadeOut(300, function(){
                                $(this).remove();
                            });
                        }, 3000);
                    });
                }
                else {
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

@can('service_category_delete')
    $(document).on("click",".deleteServiceCategoryBtn", function() {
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
                            $('#service_category-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success',response.message);
                        }
                        else {
                            toasterAlert('error',response.error);
                        }
                    },
                    error: function(response){
                        if(response.status === 400 || response.status === 422){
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
    if(imageId == 'service_category_image') {
        $('#service_category_image_check').val('true');
    }
});

</script>