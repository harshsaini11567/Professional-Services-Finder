<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

{!! $dataTable->scripts() !!}

<script>
var certificateFilesDropzone, idFilesDropzone;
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

@can('customer_edit')
    $(document).on("click", ".btnEditCustomer", function() {
        pageLoader('show');
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#editCustomer').modal('show');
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

    $(document).on('submit','#editCustomerForm', function(e) {
        e.preventDefault();
        pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = new FormData(this);
        let url = $(this).data('href');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            dataType: 'json',
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting content type
            success: function (response) {
                if(response.success) {
                    $('#editCustomer').modal('hide');
                    $('#customer-table').DataTable().ajax.reload(null, false);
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
                }else {
                    let errorLabelTitle = '';
                    $.each(response.responseJSON.errors, function (key, item) {
                        errorLabelTitle = `<span class="validation-error-block">${item[0]}</span>`;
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

@can('customer_show')
    $(document).on("click", ".btnViewCustomer", function() {
        let url = $(this).data('href');
        pageLoader();

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewCustomer').modal('show');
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

@can('customer_delete')
    $(document).on("click",".deleteCustomerBtn", function() {
        let url = $(this).data('href');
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
                            $('#customer-table').DataTable().ajax.reload(null, false);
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

$(document).on('click','.customer_status_cb', function(){
    let $this = $(this);
    let userId = $this.data('customer_id');
    let flag = true;
    let csrf_token = $('meta[name="csrf-token"]').attr('content');
    if($this.prop('checked')){
        flag = false;
    }
    Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.want_to_change_status') }}",
            icon: "warning",
            showDenyButton: true, 
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",  
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
    })
    .then(function(result) {
        if (result.isConfirmed) { 
            pageLoader('show'); 
            $.ajax({
                type: 'POST',
                url: "{{ route('customers.status') }}",
                dataType: 'json',
                data: { _token: csrf_token, id: userId },
                success: function (response) {
                    if(response.status == 'true') {
                        toasterAlert('success',response.message);
                        $('#customer-table').DataTable().ajax.reload(null, false);
                    }
                },
                error:function (response){
                    $this.prop('checked', flag);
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
        else {
            $this.prop('checked', flag);
        }
    });
});


$(document).on('change', '#country_id', function () {
    let country_id = $(this).val();
    $('#state_id').html('<option value="">Select State</option>');
    $('#city_id').html('<option value="">Select City</option>');
    if (country_id) {
        getStates(country_id);
    }
});

$(document).on('change', '#state_id', function () {
    let state_id = $(this).val();
    $('#city_id').html('<option value="">Select City</option>');
    if (state_id) {
        getCities(state_id);
    }
});

function getStates(country_id, state_id = '') {
    $.ajax({
        type: "POST",
        url: "{{ route('getStates') }}",
        data: {
            country: country_id,
            state: state_id,
            _token: '{{ csrf_token() }}'
        },
        success: function (response) {
            $('#state_id').html(response.options);
        }
    });
}

function getCities(state_id, city_id = '') {
    $.ajax({
        type: "POST",
        url: "{{ route('getCities') }}",
        data: {
            state: state_id,
            city: city_id,
            _token: '{{ csrf_token() }}'
        },
        success: function (response) {
            $('#city_id').html(response.options);
        }
    });
}

$(document).on("click", ".dropify-clear", function() {
    var imageId = $(this).prev('input').attr("id");
    if(imageId == 'user_image') {
        $('#user_image_check').val('true');
    }
});
</script>