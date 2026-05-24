<div class="modal fade show" id="ViewReportReview" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.report_review.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.reviewer')</th>
                                    <td> {{ ucwords($reportReview->reviewer->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.reviewed')</th>
                                    <td> {{ ucwords($reportReview->reviewed->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.rating')</th>
                                     <td>
                                        @for($a=1; $a<=5; $a++)
                                            <i class="ri-star-{{$reportReview->rating < $a ? 'line' : 'fill'}} rating-star yellow-star"></i>
                                        @endfor
                                    </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.review')</th>
                                    <td> {{ $reportReview->review ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.report_description')</th>
                                    <td> {{ $reportReview->report_description ?? 'N/A' }} </td>
                                </tr>

                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_review.fields.report_date')</th>
                                    <td> {{ $reportReview->report_date ?? 'N/A' }} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
            </div>
        </div>
    </div>
</div>
