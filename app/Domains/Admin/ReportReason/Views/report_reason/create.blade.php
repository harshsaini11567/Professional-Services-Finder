<div class="modal fade edit_modal" id="AddReportReason" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.create') @lang('cruds.report_reason.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="AddReportReasonForm" enctype="multipart/form-data">
                    @csrf
                    @include('ReportReason::report_reason.partials.form')
                </form>
            </div>
        </div>
    </div>
</div>