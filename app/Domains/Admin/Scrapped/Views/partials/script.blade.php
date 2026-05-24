<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

{!! $dataTable->scripts() !!}

<script>
$(document).ready(function(e){
    $(document).on('shown.bs.modal', '#AddScrapped, #EditScrapped', function () {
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
    });
});

@can('scrapped_show')
    $(document).on("click", ".btnShowScrapped", function() {
        pageLoader('show');
        var url = $(this).data('href');
        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewScrapped').modal('show');
                }
                else {
                    toasterAlert('error',response.error);
                }
            },
            error: function(res){
                toasterAlert('error',res.responseJSON.error);
            },
            complete: function(xhr){
                pageLoader('hide');
            }
        });
    });
@endcan

@can('scrapped_delete')
    $(document).on("click",".deleteScrappedBtn", function() {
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
                            $('#scrapped-table').DataTable().ajax.reload(null, false);
                            toasterAlert('success',response.message);
                        }
                        else {
                            toasterAlert('error',response.error);
                        }
                    },
                    error: function(res){
                        toasterAlert('error',res.responseJSON.error);
                    },
                    complete: function(xhr){
                        pageLoader('hide');
                    }
                });
            }
        });
    });
@endcan

@can('scrapped_send')
    $(document).on('click', '.sendScrappedBtn', function () {
        let url = $(this).data('href');
        console.log(url);
        Swal.fire({
                title: "{{ trans('global.areYouSure') }}",
                text: "{{ trans('global.resendMail') }}",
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
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (response) {
                            if(response.success) {
                                $('#scrapped-table').DataTable().ajax.reload(null, false);
                                toasterAlert('success',response.message);
                            }
                            else {
                                toasterAlert('error',response.error);
                            }
                        },
                        error: function(res){
                            toasterAlert('error',res.responseJSON.error);
                        },
                        complete: function(xhr){
                            pageLoader('hide');
                        }
                    });
                }
            });
    });
@endcan

</script>

<script>
    $(document).ready(function() {
        $('#importScrappedUser').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('scrappeds.import') }}",
                type: "POST",
                data: formData,
                processData: false, // prevent jQuery from automatically transforming data
                contentType: false,
                beforeSend: function() {
                    // optional: show loader or disable button
                    $('button[type=submit]').prop('disabled', true).text('Importing...');
                },
                success: function(response) {
                    toasterAlert('success',response.message);

                    setTimeout(function() {                  
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr) {
                    if (xhr.responseJSON?.errors) {
                        let errors = Object.values(xhr.responseJSON.errors).flat().join("\n");
                        toasterAlert('error',errors);
                    } else {
                        toasterAlert('error','Something went wrong!');
                    }
                },
                complete: function() {
                    $('button[type=submit]').prop('disabled', false).text('Import');
                    $('#json_file').val('');
                }
            });
        });
    });
</script>

<script>
    $('#btnImportFolder').click(function () {
        $.ajax({
            url: "{{ route('scrappeds.import') }}",
            type: "POST",
            data: {_token: "{{ csrf_token() }}"},
            beforeSend: function() {
                $('#btnImportFolder').prop('disabled', true).text('Importing...');
            },
            success: function(response) {
                toasterAlert('success', response.message);
            },
            error: function(err) {
                toasterAlert('error', 'Something went wrong');
            },
            complete: function() {
                $('#btnImportFolder').prop('disabled', false).text('Import From Folder');
            }
        });
    });
</script>