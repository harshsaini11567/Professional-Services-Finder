<div class="modal fade show" id="ViewReportReason" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-modal="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">@lang('global.show') @lang('cruds.report_reason.title_singular')</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="mb-2 normal_width_table">
                        <table class="table table-striped">
                            <tbody>
                                @php
                                    $translations = $reportReason->translations->sortBy(function($t) {
                                        return array_search($t->locale, array_keys(config('constant.languages')));
                                    });
                                @endphp
                                @foreach($translations as $trans)
                                <tr>
                                    <th style="width:150px;">@lang('cruds.report_reason.fields.title') ({{ config('constant.languages')[$trans->locale] }})</th>
                                    <td> {{ $trans->title ?? 'N/A' }} </td>
                                </tr>
                                @endforeach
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
