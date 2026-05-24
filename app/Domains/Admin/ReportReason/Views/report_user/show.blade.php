<div class="modal fade show" id="ViewReportUser" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.report_user.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_user.fields.blocked_by')</th>
                                    <td> {{ ucwords(optional($reportUser->blocked)->name) ?? 'N/A' }} </td>
                                </tr>
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_user.fields.blocked_user')</th>
                                    <td> {{ ucwords(optional($reportUser->blocker)->name) ?? 'N/A' }} </td>
                                </tr>
                                <!-- <tr>
                                    <th style="width:150px;">@lang('cruds.report_user.fields.report_reason')</th>
                                    <td> {{ $reportUser->reason->translation->title ?? 'N/A' }} </td>
                                </tr> -->
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_user.fields.description')</th>
                                    <td> {{ $reportUser->description ?? 'N/A' }} </td>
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
