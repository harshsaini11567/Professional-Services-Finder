<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/tinymce/js/tinymce/tinymce.min.js')}}"></script>

{!! $dataTable->scripts() !!}

<script>

$(document).on('shown.bs.modal', '.modal', function () {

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
    $('.tinymce-editor').each(function () {
        let id = $(this).attr('id');
        let dir = $(this).data('dir');
        if (tinymce.get(id)) {
            tinymce.get(id).remove();
        }
        let tinySettings = {
            selector: `#${id}`,
            height: 300,
            plugins: [
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
        };
        if ($(this).data('dir') === 'rtl') {
            tinySettings['directionality'] = 'rtl';
            tinySettings['content_style'] += ' body { direction: rtl; text-align: right; }';
        }
        tinymce.init(tinySettings);
    });

    // $('.dropify').dropify();
    // $('.dropify-errors-container').remove();
    // $('.dropify-wrapper').find('.dropify-clear').hide();
});


// $(document).on('shown.bs.modal', '.modal', function () {


//     $('.dropify').dropify();
//     $('.dropify-errors-container').remove();
//     // $('.dropify-wrapper').find('.dropify-clear').hide();
// });

@can('plan_edit')
    $(document).on("click", ".btnEditPlan", function() {
        pageLoader('show');
        let url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('.popup_render_div').html(response.htmlView);
                    $('#editPlan').modal('show');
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

    $(document).on('submit','#editPlanListingForm', function(e) {
        e.preventDefault();
       pageLoader('show', true);

        $('.validation-error-block').remove();
        var formData = $(this).serialize();

        var url = $(this).data('href');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    $('#editPlan').modal('hide');
                    toasterAlert('success',response.message);
                    
                    setTimeout(function() {                  
                        window.location.reload();
                    }, 1000);
                }
                else {
                    toasterAlert('error', response.error);
                }
            },
            error: function (response) {
                if(response.responseJSON.error_type == 'something_error'){
                    toasterAlert('error',response.responseJSON.error);
                } else {
                    var errorLabelTitle = '';
                    $.each(response.responseJSON.errors, function (key, item) {
                        errorLabelTitle = '<span class="validation-error-block">'+item[0]+'</span>';

                        $("input[name='" + key + "']").after(errorLabelTitle);
                        $("textarea[name='" + key + "']").after(errorLabelTitle);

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

@can('plan_show')

    $(document).on("click", ".btnViewPlan", function() {
        console.log("btnViewPlan");
        pageLoader('show');
        var url = $(this).data('href');

        $.ajax({
            type: 'get',
            url: url,
            dataType: 'json',
            success: function (response) {
                if(response.success) {
                    
                    $('.popup_render_div').html(response.htmlView);
                    $('#ViewPlan').modal('show');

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



</script>