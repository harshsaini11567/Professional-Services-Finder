<div class="card-body">
    @php $reportReason = $reportReason ?? null; @endphp
    @foreach (config('constant.languages') as $locale => $label)
    @php
        $translations = optional($reportReason)->translations ?? collect();
        $translation = $translations->firstWhere('locale', $locale);
    @endphp
    <div class="form-group">
        <label for="title_{{ $locale }}">@lang('cruds.report_reason.fields.title') ({{ $label }})<span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="title_{{ $locale }}" name="translations[{{ $locale }}][title]" value="{{ old("translations.$locale.title", optional($translation)->title) }}" required>
    </div>
    @endforeach

</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary submitBtn">@lang('global.save')</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('global.close')</button>
</div>