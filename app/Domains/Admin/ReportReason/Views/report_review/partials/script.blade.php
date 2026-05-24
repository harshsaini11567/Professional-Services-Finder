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



@can('report_review_show')
    $(document).on("click", ".btnViewReportReview", function() {
        pageLoader('show');
        var url = $(this).data('href');
        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewReportReview').modal('show');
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

$(document).on('click','.btn-delete-report', function(){
    let $this = $(this);
    let reviewId = $this.data('id');
    var url = $(this).data('href');
    let csrf_token = $('meta[name="csrf-token"]').attr('content');
    Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.approve_review_request') }}",
            icon: "warning",
            showDenyButton: true, 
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
                data: { _token: csrf_token, id: reviewId},
                success: function (response) {
                    if(response.success) {
                        toasterAlert('success',response.message);
                        $('#report_review-table').DataTable().ajax.reload(null, false);
                    }
                },
                error:function (response){
                    $this.prop('checked', flag);
                    toasterAlert('error',response.error);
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

$(document).on('click','.btn-decline-report', function(){
    let $this = $(this);
    let reviewId = $this.data('id');
    var url = $(this).data('href');
    let csrf_token = $('meta[name="csrf-token"]').attr('content');
    Swal.fire({
            title: "{{ trans('global.areYouSure') }}",
            text: "{{ trans('global.decline_review_request') }}",
            icon: "warning",
            showDenyButton: true, 
            confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",  
            denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
    })
    .then(function(result) {
        if (result.isConfirmed) { 
            pageLoader('show'); 
            $.ajax({
                type: 'PUT',
                url: url,
                dataType: 'json',
                data: {_token: csrf_token, id: reviewId},
                success: function (response) {
                    if(response.success) {
                        toasterAlert('success',response.message);
                        $('#report_review-table').DataTable().ajax.reload(null, false);
                    }
                },
                error:function (response){
                    $this.prop('checked', flag);
                    toasterAlert('error',response.error);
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

</script>