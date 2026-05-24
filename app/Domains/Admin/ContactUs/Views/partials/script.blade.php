<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>

<script src="{{asset('admin-assets/vendor/select2/js/select2.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/dropify/dropify.min.js')}}"></script>
<script src="{{asset('admin-assets/vendor/tinymce/js/tinymce/tinymce.min.js')}}"></script>

{!! $dataTable->scripts() !!}

<script>

// $(document).on('shown.bs.modal', '.modal', function () {

//     $('.select2').select2({
//         width: '100%',
//         dropdownParent: $('.modal'),
//         dropdownPosition: 'below',
//         selectOnClose: false
//     });
//     $('.tinymce-editor').each(function () {
//         let id = $(this).attr('id');
//         let dir = $(this).data('dir');
//         if (tinymce.get(id)) {
//             tinymce.get(id).remove();
//         }
//         let tinySettings = {
//             selector: `#${id}`,
//             height: 300,
//             plugins: [
//                 'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
//                 'insertdatetime', 'media', 'table', 'wordcount'
//             ],
//             toolbar: 'undo redo | blocks | ' +
//                 'bold italic backcolor | alignleft aligncenter ' +
//                 'alignright alignjustify | bullist numlist outdent indent | ' +
//                 'removeformat',
//             content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
//         };
//         if ($(this).data('dir') === 'rtl') {
//             tinySettings['directionality'] = 'rtl';
//             tinySettings['content_style'] += ' body { direction: rtl; text-align: right; }';
//         }
//         tinymce.init(tinySettings);
//     });

//     // $('.dropify').dropify();
//     // $('.dropify-errors-container').remove();
//     // $('.dropify-wrapper').find('.dropify-clear').hide();
// });

@can('contact_us_show')

$(document).on("click", ".btnViewContactUs", function() {

    pageLoader('show');

    var url = $(this).data('href');

    $.ajax({
        type: 'get',
        url: url,
        dataType: 'json',

        success: function (response) {

            if(response.success){

                $('.popup_render_div').html(response.htmlView);

                $('#ViewContactUs').modal('show');

            } else {

                toasterAlert('error',response.error);

            }

        },

        error: function(response){

            toasterAlert('error',"Something went wrong");

        },

        complete: function(){

            pageLoader('hide');

        }

    });

});
@endcan



</script>