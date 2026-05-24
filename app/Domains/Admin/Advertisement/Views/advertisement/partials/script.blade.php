<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>
<script src="{{asset('admin-assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>

<!-- English locale (optional, English is default) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.en-GB.min.js"></script>

<!-- Arabic locale -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.ar.min.js"></script>

{!! $dataTable->scripts() !!}

<script>

$(document).ready(function () {
    
    
});

$(document).on('shown.bs.modal', '.modal', function () {
    $('.select2').select2({
        width: '100%',
        dropdownParent: $('.modal'),
        dropdownPosition: 'below',
        selectOnClose: false
    });

    
    let currentLang = "{{ app()->getLocale() }}";
    $('#start_date').datepicker({
        format: "{{ config('constant.js_date_format.date') }}",
        autoclose: true,
        startDate: new Date(),
        language: currentLang // Automatically sets correct language
    }).on('changeDate', function(e) {
        // Save ISO format to hidden field
        let date = e.format('yyyy-mm-dd');
        $('#start_date_hidden').val(date);
    });

    $('#end_date').datepicker({
        format: "{{ config('constant.js_date_format.date') }}",
        autoclose: true,
        startDate: new Date(),
        language: currentLang // Automatically sets correct language
    }).on('changeDate', function(e) {
        // Save ISO format to hidden field
        let date = e.format('yyyy-mm-dd');
        $('#end_date_hidden').val(date);
    });

    $('.dropify').dropify();
    $('.dropify-errors-container').remove();
    $('.dropify-wrapper').find('.dropify-clear').hide();
});

@can('advertisement_create')
    $(document).on("click", ".btnAddAdvertisement", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: "{{route('advertisements.create')}}",
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#AddAdvertisement').modal('show');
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

    $(document).on('submit','#AddAdvertisementForm', function(e) {
        e.preventDefault();
        pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: "{{route('advertisements.store')}}",
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.success) {
                    $('#AddAdvertisement').modal('hide');
                    $('#advertisement-table').DataTable().ajax.reload(null, false);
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
                         $("#"+key).siblings('.select2').after(errorLabelTitle);

                        if(key == 'advertisement_image'){
                            $(`input[name='${key}']`).closest('.form-group').append(errorLabelTitle);
                        }else{
                            input.after(errorLabelTitle);
                        }
                    });
                }
            },
            complete: function(xhr){
                pageLoader('hide', true);
            }
        });
    }); 
@endcan

@can('advertisement_show')
    $(document).on("click", ".btnViewAdvertisement", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewAdvertisement').modal('show');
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

@can('advertisement_edit')
    $(document).on("click", ".btnEditAdvertisement", function() {
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#editAdvertisement').modal('show');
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

    $(document).on('submit','#editAdvertisementForm', function(e) {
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
                    $('#editAdvertisement').modal('hide');
                    $('#advertisement-table').DataTable().ajax.reload(null, false);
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
                        $("#"+key).siblings('.select2').after(errorLabelTitle); 
                        if(key == 'advertisement_image'){
                            $(`input[name='${key}']`).closest('.form-group').append(errorLabelTitle);
                        }else{
                            input.after(errorLabelTitle);
                        }             
                    });
                }
            },
            complete: function(xhr){
                pageLoader('hide', true);
            }
        });
    }); 
@endcan

@can('advertisement_delete')
    $(document).on("click",".deleteAdvertisementBtn", function() {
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
                            $('#advertisement-table').DataTable().ajax.reload(null, false);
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
    if(imageId == 'advertisement_image') {
        $('#advertisement_image_check').val('true');
    }
});

</script>